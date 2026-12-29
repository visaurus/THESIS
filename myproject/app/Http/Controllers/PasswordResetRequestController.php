<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Mail\PasswordResetLinkMail;
use App\Mail\PasswordResetRequestDeniedMail;
use App\Models\PasswordResetRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PasswordResetRequestController extends Controller
{
    private const SYSTEM_ADMIN_VISIBLE_ROLES = [
        'ldmed_employee',
        'ldmed_chief',
        'lgu',
    ];

    private const SUPER_ADMIN_VISIBLE_ROLES = [
        'system_admin',
        ...self::SYSTEM_ADMIN_VISIBLE_ROLES,
    ];

    public function index(Request $request): View
    {
        $actor = $request->user();
        $visibleRoles = $this->visibleRoles($actor);

        $requests = PasswordResetRequest::with(['user.role', 'reviewer'])
            ->whereIn('requester_role_id', $visibleRoles)
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('password-requests.index', [
            'requests' => $requests,
            'isSuperAdmin' => $actor->User_Role_ID === 'super_admin',
        ]);
    }

    public function downloadGovernmentId(Request $request, int $requestId): StreamedResponse
    {
        $passwordRequest = $this->visibleRequest($request->user(), $requestId);
        abort_unless(
            $passwordRequest->status === 'pending' && $passwordRequest->government_id_path,
            404,
        );

        $disk = Storage::disk('local');
        abort_unless($disk->exists($passwordRequest->government_id_path), 404);

        $extension = pathinfo($passwordRequest->government_id_path, PATHINFO_EXTENSION);

        return $disk->download(
            $passwordRequest->government_id_path,
            'government-id.'.$extension,
            ['X-Content-Type-Options' => 'nosniff'],
        );
    }

    public function approve(Request $request, int $requestId): RedirectResponse
    {
        $actor = $request->user();
        $passwordRequest = $this->visibleRequest($actor, $requestId);
        $user = $passwordRequest->user;
        $path = $passwordRequest->government_id_path;
        $token = Str::random(64);

        DB::transaction(function () use ($actor, $passwordRequest, $user, $token): void {
            $lockedRequest = PasswordResetRequest::whereKey($passwordRequest->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless($lockedRequest->status === 'pending', 409, 'This request has already been reviewed.');
            abort_unless($user->Account_Status === 'Active', 409, 'The account is no longer active.');

            DB::table('password_recovery_links')->updateOrInsert(
                ['email' => $user->Email],
                [
                    'token_hash' => Hash::make($token),
                    'purpose' => 'reset',
                    'expires_at' => now()->addMinutes(30),
                    'created_at' => now(),
                ],
            );

            $resetUrl = route('password.reset', [
                'token' => $token,
                'email' => $user->Email,
            ]);
            Mail::to($user->Email)->send(new PasswordResetLinkMail($resetUrl));

            $lockedRequest->update([
                'status' => 'approved',
                'reviewed_by' => $actor->User_ID,
                'reviewed_at' => now(),
                'government_id_path' => null,
            ]);
        });

        $this->deleteReviewedFile($path);

        return redirect()->route($this->inboxRoute($actor))
            ->with('status', 'Request approved. A password reset link was emailed to the user.');
    }

    public function reject(Request $request, int $requestId): RedirectResponse
    {
        $actor = $request->user();
        $passwordRequest = $this->visibleRequest($actor, $requestId);
        $user = $passwordRequest->user;
        $path = $passwordRequest->government_id_path;

        DB::transaction(function () use ($actor, $passwordRequest, $user): void {
            $lockedRequest = PasswordResetRequest::whereKey($passwordRequest->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless($lockedRequest->status === 'pending', 409, 'This request has already been reviewed.');

            Mail::to($user->Email)->send(new PasswordResetRequestDeniedMail());

            $lockedRequest->update([
                'status' => 'rejected',
                'reviewed_by' => $actor->User_ID,
                'reviewed_at' => now(),
                'government_id_path' => null,
            ]);
        });

        $this->deleteReviewedFile($path);

        return redirect()->route($this->inboxRoute($actor))
            ->with('status', 'Request rejected. The user was notified by email.');
    }

    private function visibleRequest(User $actor, int $requestId): PasswordResetRequest
    {
        return PasswordResetRequest::with('user.role')
            ->whereKey($requestId)
            ->whereIn('requester_role_id', $this->visibleRoles($actor))
            ->firstOrFail();
    }

    /**
     * @return list<string>
     */
    private function visibleRoles(User $actor): array
    {
        return $actor->User_Role_ID === 'super_admin'
            ? self::SUPER_ADMIN_VISIBLE_ROLES
            : self::SYSTEM_ADMIN_VISIBLE_ROLES;
    }

    private function inboxRoute(User $actor): string
    {
        return $actor->User_Role_ID === 'super_admin'
            ? 'superadmin.password-requests.index'
            : 'systemadmin.password-requests.index';
    }

    private function deleteReviewedFile(?string $path): void
    {
        if ($path === null) {
            return;
        }

        $disk = Storage::disk('local');
        if (! $disk->delete($path) && $disk->exists($path)) {
            throw new RuntimeException('The reviewed government ID could not be deleted from private storage.');
        }
    }
}
