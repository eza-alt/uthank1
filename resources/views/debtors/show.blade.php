
<x-layouts.app title="View Debtor">

    <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Debtors Details</h1>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 mt-5">
        <div>
            <h2 class="text-xl font-semibold">Debtor Info</h2>
            
            <hr>
            <div class="grid-cols-2 grid">
                <div><b>Last Name:</b></div>
                <div>{{ $debtor->lname }}</div>
            </div>
             
            <div class="grid-cols-2 grid">
                <div><b>First Name:</b></div>
                <div>{{ $debtor->fname }}</div>
            </div>
            <div class="grid-cols-2 grid">
                <div><b>Address:</b></div>
                <div>{{ $debtor->barangay }}, {{ $debtor->town }}, {{ $debtor->province }}</div>
            </div>
            <div class="grid-cols-2 grid">
                <div><b>Phone Number:</b></div>
                <div>{{ $debtor->cell_no }}</div>
            </div>
        </div>
        <div>
            <h2 class="text-xl font-semibold">Loans</h2>
            <hr>

            <label for="loan-type-filter" class="mt-3 mr-2 inline-block">Filter by type:</label>
            <select id="loan-type-filter" class="rounded border px-2 py-1">
                <option value="all">All types</option>
                <option value="monthly">Monthly</option>
                <option value="weekly">Weekly</option>
                <option value="daily">Daily</option>
            </select>

            <table class="w-100">
                <thead>
                    <tr>
                        <th class=" border px-6 py-2">Loan ID</th>
                        <th class=" border px-6 py-2">Debtor Name</th>
                        <th class=" border px-6 py-2">Type</th>
                        <th class=" border px-6 py-2">Terms</th>
                        <th class=" border px-6 py-2">Principal</th>
                        
                    </tr>
                </thead>
                <tbody>
                  @forelse ($loans as $loan)
                                        <tr data-loan-type="{{ strtolower($loan->type) }}">
                        <td class="border px-6 py-2">{{ $loan->id }}</td>
                        <td class="border px-6 py-2">{{ $loan->debtor->fname }} {{ $loan->debtor->lname }}</td>
                        <td class="border px-6 py-2">{{ $loan->type }}</td>
                        <td class="border px-6 py-2">{{ $loan->terms }}</td>
                        <td class="border px-6 py-2">{{ $loan->principal }}</td>

                      
                    </tr>
                  @empty
                    <tr>
                        <td colspan="6" class="text-center">No loans yet.</td>
                    </tr>
                  @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        document.getElementById('loan-type-filter').addEventListener('change', function () {
            const selectedType = this.value;

            document.querySelectorAll('[data-loan-type]').forEach(function (row) {
                row.hidden = selectedType !== 'all' && row.dataset.loanType !== selectedType;
            });
        });
    </script>

</x-layouts.app>
