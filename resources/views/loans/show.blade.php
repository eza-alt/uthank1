
<x-layouts.app title="View Loan">

    <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">
        Loan Details
    </h1>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 mt-5">

     
        <div>
            <h2 class="text-xl font-semibold">Loan Info</h2>

            <hr>

            <div class="grid grid-cols-2">
                <div><b>Loan ID:</b></div>
                <div>{{ $loan->id }}</div>
            </div>

            <div class="grid grid-cols-2">
                <div><b>Debtor Name:</b></div>
                <div>{{ $loan->debtor->fname }} {{ $loan->debtor->lname }}</div>
            </div>

            <div class="grid grid-cols-2">
                <div><b>Loan Type:</b></div>
                <div>{{ ucfirst($loan->type) }}</div>
            </div>

            <div class="grid grid-cols-2">
                <div><b>Terms:</b></div>
                <div>{{ $loan->terms }}</div>
            </div>

            <div class="grid grid-cols-2">
                <div><b>Principal:</b></div>
                <div>{{ number_format($loan->principal, 2) }}</div>
            </div>

            <div class="grid grid-cols-2">
                <div><b>Interest Rate:</b></div>
                <div>{{ $loan->interest_rate }}%</div>
            </div>

            <div class="grid grid-cols-2">
                <div><b>Status:</b></div>
                <div>{{ ucfirst($loan->status) }}</div>
            </div>
        </div>

      
        <div>
            <h2 class="text-xl font-semibold">Recorded Payments</h2>

            <hr>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr>
                            <th class="border px-4 py-2">Date</th>
                            <th class="border px-4 py-2">OR No.</th>
                            <th class="border px-4 py-2">Payee</th>
                            <th class="border px-4 py-2">Amount</th>
                        </tr>
                    </thead>

                    <tbody>
                        @php
                            $payments = $loan->paymentSchedules
                                ->flatMap(fn ($schedule) => $schedule->paidPaymentSchedules)
                                ->unique('payment_id');
                        @endphp

                        @forelse ($payments as $paid)
                            <tr>
                                <td class="border px-4 py-2">
                                    {{ $paid->payment->paid_at }}
                                </td>

                                <td class="border px-4 py-2">
                                    {{ $paid->payment->receipt_no }}
                                </td>

                                <td class="border px-4 py-2">
                                    {{ $paid->payment->payor }}
                                </td>

                                <td class="border px-4 py-2">
                                    {{ number_format($paid->payment->amount, 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="border px-4 py-2 text-center">
                                    No recorded payments found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <div class="text-blue-500 hover:text-blue-700 mt-4">
        <a href="{{ route('loans.index') }}">Back to Loans</a>
    </div>

</x-layouts.app>
