@php
    $showOtpModal = session('otp_required') || old('otp_modal') || $errors->has('code');
@endphp

@if ($showOtpModal)
    <div
        id="otpModal"
        role="dialog"
        aria-modal="true"
        aria-labelledby="otpModalTitle"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/75 px-4 backdrop-blur-xs"
    >
        <div class="w-full max-w-[420px] rounded-2xl border border-white/15 bg-[#1b002e] p-6 text-white shadow-2xl">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h2 id="otpModalTitle" class="text-xl font-bold tracking-wide">
                        Email Verification
                    </h2>
                    <p class="mt-1 text-sm text-white/75">
                        Enter the verification code sent to
                        <span class="font-semibold text-white">
                            {{ session('otp_email') ?? old('email') ?? 'your email' }}
                        </span>.
                    </p>
                </div>

                <button
                    type="button"
                    onclick="document.getElementById('otpModal')?.remove()"
                    aria-label="Close verification popup"
                    class="rounded-lg px-2 py-1 text-sm text-white/70 hover:bg-white/10 hover:text-white cursor-pointer"
                >
                    ✕
                </button>
            </div>

            <form action="{{ route('email-otp.verify') }}" method="POST" class="mt-5 space-y-4">
                @csrf
                <input type="hidden" name="otp_modal" value="1">

                <div>
                    <label for="otp_code" class="mb-1.5 block text-sm text-white">
                        Verification Code
                    </label>
                    <input
                        id="otp_code"
                        name="code"
                        type="text"
                        inputmode="numeric"
                        autocomplete="one-time-code"
                        maxlength="6"
                        required
                        autofocus
                        placeholder="Enter 6-digit code"
                        class="w-full rounded-[8px] border-0 bg-white px-[14px] py-[13px] text-center font-[Arial,Helvetica,sans-serif] text-lg tracking-[0.35em] text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#ffb800]"
                    />
                    @error('code')
                        <p class="mt-1.5 text-xs text-[#ffd166]">{{ $message }}</p>
                    @enderror
                </div>

                <button
                    type="submit"
                    class="w-full rounded-full bg-[#ffb800] px-6 py-[12px] text-[15px] font-bold text-[#1a002b] transition-colors hover:bg-[#e5a600] cursor-pointer"
                >
                    Verify Code
                </button>
            </form>

            <form action="{{ route('email-otp.resend') }}" method="POST" class="mt-3 text-center">
                @csrf
                <button
                    type="submit"
                    class="text-xs font-medium text-[#ffb800] underline-offset-4 hover:underline cursor-pointer"
                >
                    Resend OTP
                </button>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                document.getElementById('otpModal')?.remove();
            }
        });
    </script>
@endif