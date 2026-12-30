@extends('layouts.default')

@section('sidebar')
    @include('layouts.lgu_sidebar')
@endsection

@section('content')
<div class="min-h-screen bg-[#f3eef8] px-6 py-7">
    <div class="w-full">
        <div class="mb-6">
            <h1 class="text-3xl font-bold tracking-tight text-[#4a0d67]">Requirements Guide</h1>
            <p class="mt-1 text-sm text-gray-500">
                What you LGU prepares for a CNDSC/BC request, based on the BLGF process flowchart.
            </p>
        </div>
    </div>

    <div class="w-full rounded-2xl bg-white p-6 shadow-sm sm:p-7">
        <h2 class="text-xl font-bold tracking-tight text-[#4a0d67]">WHERE AND HOW TO SUBMIT</h2>

        <ul class="list-disc space-y-2 pl-5 text-sm leading-relaxed text-gray-600 p-4">
            <li>
                LGUs submit the request and supporting documents electronically in
                <strong class="font-semibold text-gray-800">PDF</strong> (BLGF Memorandum Circular No. 007.2020).
            </li>
            <li>
                LGUs outside the NCR send them to the
                <strong class="font-semibold text-gray-800">BLGF Regional Office</strong>;
                LGUs in the <strong class="font-semibold text-gray-800">NCR</strong> send them directly to the
                <strong class="font-semibold text-gray-800">BLGF Central Office</strong>.
            </li>
            <li>
                The request is submitted by the Local Chief Executive or Local Treasurer, or an authorized representative.
            </li>
            <li>
                As a standard policy of the Bureau, the request is only received once all documentary requirements are complied with.
            </li>
        </ul>
    </div>
    <br><br>
    <div class="w-full rounded-2xl bg-white p-6 shadow-sm sm:p-7">
        <h2 class="text-xl font-bold tracking-tight text-[#4a0d67]">DOCUMENTARY documents</h2><br>
        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left">
                <thead>
                    <tr class="border-b border-gray-200 text-xs font-bold uppercase tracking-wider text-gray-500">
                        <th class="w-1/5 pb-3 pr-4">GROUP</th>
                        <th class="w-3/5 pb-3 pr-4">DOCUMENT</th>
                        <th class="w-1/5 pb-3 text-right sm:text-left">REQUIRED / CONDITIONAL</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 text-sm text-gray-700">
                    <tr>
                        <td class="py-4 pr-4 align-top font-medium text-gray-600">
                            Basic Requirements
                        </td>
                        <td class="py-4 pr-4 align-top">
                            <p class="font-medium text-gray-800">LCE Letter Request</p>
                            <p class="mt-0.5 text-xs text-gray-500">
                                Signed by the Local Chief Executive. States the lending institution, loan terms, specific loan purpose and contact details (Annex A template).
                            </p>
                        </td>
                        <td class="py-4 align-middle text-right sm:text-left">
                            <span class="inline-flex items-center rounded-full bg-purple-100 px-3 py-1 text-xs font-semibold text-[#6b1593]">
                                Required
                            </span>
                        </td>
                    </tr>

                    <tr>
                        <td class="py-4 pr-4 align-top font-medium text-gray-600">
                            Basic Requirements
                        </td>
                        <td class="py-4 pr-4 align-top">
                            <p class="font-medium text-gray-800">Offer Sheet / Letter of the Lending Institution</p>
                            <p class="mt-0.5 text-xs text-gray-500">
                                Shows the grace period, repayment period, interest rate and other applicable terms of the proposed loan. Supports the letter request.
                            </p>
                        </td>
                        <td class="py-4 align-middle text-right sm:text-left">
                            <span class="inline-flex items-center rounded-full bg-purple-100 px-3 py-1 text-xs font-semibold text-[#6b1593]">
                                Required
                            </span>
                        </td>
                    </tr>

                    <tr>
                        <td class="py-4 pr-4 align-top font-medium text-gray-600">
                            Basic Requirements
                        </td>
                        <td class="py-4 pr-4 align-top">
                            <p class="font-medium text-gray-800">Annex A - Detailed Loan Purpose</p>
                            <p class="mt-0.5 text-xs text-gray-500">
                                Detailed purpose of the loan. Avoid vague words such as "various" and "others".
                            </p>
                        </td>
                        <td class="py-4 align-middle text-right sm:text-left">
                            <span class="inline-flex items-center rounded-full bg-purple-100 px-3 py-1 text-xs font-semibold text-[#6b1593]">
                                Required
                            </span>
                        </td>
                    </tr>

                    <tr>
                        <td class="py-4 pr-4 align-top font-medium text-gray-600">
                            Basic Requirements
                        </td>
                        <td class="py-4 pr-4 align-top">
                            <p class="font-medium text-gray-800">Treasurer's Letter - Certification of Existing Loan</p>
                            <p class="mt-0.5 text-xs text-gray-500">
                                Certification on existing loans or absence of loans, issued by the Local Treasurer (Annex B template).
                            </p>
                        </td>
                        <td class="py-4 align-middle text-right sm:text-left">
                            <span class="inline-flex items-center rounded-full bg-purple-100 px-3 py-1 text-xs font-semibold text-[#6b1593]">
                                Required
                            </span>
                        </td>
                    </tr>

                    <tr>
                        <td class="py-4 pr-4 align-top font-medium text-gray-600">
                            Basic Requirements
                        </td>
                        <td class="py-4 pr-4 align-top">
                            <p class="font-medium text-gray-800">Amortization Schedule of Existing Loan</p>
                            <p class="mt-0.5 text-xs text-gray-500">
                                Supports the Certification of Existing Loan.
                            </p>
                        </td>
                        <td class="py-4 align-middle text-right sm:text-left">
                            <span class="inline-flex items-center rounded-full bg-purple-100 px-3 py-1 text-xs font-semibold text-[#6b1593]">
                                Required
                            </span>
                        </td>
                    </tr>
                </tbody>
            </table>
    </div>
</div>
@endsection