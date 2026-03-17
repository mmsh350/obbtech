@extends('layouts.receipt')

@section('title', 'Transaction Receipt')

@section('content')

    @php
        $status = strtolower($transaction->status);
        $statusClass = match ($status) {
            'approved', 'successful' => 'text-emerald-600',
            'rejected', 'failed' => 'text-red-600',
            default => 'text-amber-600',
        };
        $bgClass = match ($status) {
            'approved', 'successful' => 'bg-emerald-100',
            'rejected', 'failed' => 'bg-red-100',
            default => 'bg-amber-100',
        };
        $blobClass = match ($status) {
            'approved', 'successful' => 'bg-emerald-50',
            'rejected', 'failed' => 'bg-red-50',
            default => 'bg-amber-50',
        };
        $statusMessage = match ($status) {
            'approved', 'successful' => 'Successfully Processed',
            'rejected', 'failed' => 'Transaction Failed',
            default => 'Pending Validation',
        };
        $statusIcon = match ($status) {
            'approved', 'successful' => 'check-circle',
            'rejected', 'failed' => 'x-circle',
            default => 'alert-circle',
        };
    @endphp

    <div class="mx-auto flex w-full max-w-2xl flex-col gap-6">
        <!-- Receipt Card -->
        <div id="receipt"
             class="relative overflow-hidden rounded-[2rem] border border-slate-100 bg-white p-8 shadow-[0_8px_30px_rgb(0,0,0,0.04)] sm:p-10">

            <!-- Decorative blob -->
            <div
                 class="{{ $blobClass }} absolute right-0 top-0 -mr-16 -mt-16 h-32 w-32 rounded-full opacity-100 blur-2xl">
            </div>

            <!-- Header -->
            <div class="relative z-10 mb-8 text-center">
                <div
                     class="{{ $bgClass }} {{ $statusClass }} mx-auto mb-4 flex h-20 w-20 items-center justify-center rounded-[2rem]">
                    <i data-lucide="{{ $statusIcon }}"
                       class="h-10 w-10"></i>
                </div>
                <h2 class="font-heading mb-1 text-3xl font-bold text-indigo-950">Transaction Receipt</h2>
                <p class="{{ $statusClass }} text-sm font-bold uppercase tracking-wider">{{ $statusMessage }}</p>
            </div>

            <hr class="mb-8 border-dashed border-slate-100">

            <!-- Table -->
            <div class="relative overflow-hidden rounded-2xl border border-slate-100">
                <table class="w-full text-left text-sm text-slate-600">
                    <tbody class="divide-y divide-slate-100">
                        <tr class="transition-colors hover:bg-slate-50">
                            <th
                                class="w-1/3 border-r border-slate-100 bg-slate-50/50 px-6 py-4 font-semibold text-slate-700">
                                <div class="flex items-center gap-2">
                                    <i data-lucide="receipt"
                                       class="h-4 w-4 text-slate-400"></i>
                                    Reference No.
                                </div>
                            </th>
                            <td class="px-6 py-4 font-bold text-indigo-950">{{ strtoupper($transaction->referenceId) }}</td>
                        </tr>
                        <tr class="transition-colors hover:bg-slate-50">
                            <th
                                class="w-1/3 border-r border-slate-100 bg-slate-50/50 px-6 py-4 font-semibold text-slate-700">
                                <div class="flex items-center gap-2">
                                    <i data-lucide="tag"
                                       class="h-4 w-4 text-slate-400"></i>
                                    Service Type
                                </div>
                            </th>
                            <td class="px-6 py-4 font-medium text-slate-800">{{ strtoupper($transaction->service_type) }}
                            </td>
                        </tr>
                        <tr class="transition-colors hover:bg-slate-50">
                            <th
                                class="w-1/3 border-r border-slate-100 bg-slate-50/50 px-6 py-4 font-semibold text-slate-700">
                                <div class="flex items-center gap-2">
                                    <i data-lucide="info"
                                       class="h-4 w-4 text-slate-400"></i>
                                    Description
                                </div>
                            </th>
                            <td class="px-6 py-4 text-slate-600">{{ $transaction->service_description }}</td>
                        </tr>
                        <tr class="transition-colors hover:bg-slate-50">
                            <th
                                class="w-1/3 border-r border-slate-100 bg-slate-50/50 px-6 py-4 font-semibold text-slate-700">
                                <div class="flex items-center gap-2">
                                    <i data-lucide="activity"
                                       class="h-4 w-4 text-slate-400"></i>
                                    Status
                                </div>
                            </th>
                            <td
                                class="{{ $statusClass }} flex items-center gap-1.5 px-6 py-4 text-xs font-bold uppercase tracking-wider">
                                {{ strtoupper($transaction->status) }}
                            </td>
                        </tr>
                        <tr class="transition-colors hover:bg-slate-50">
                            <th
                                class="w-1/3 border-r border-slate-100 bg-slate-50/50 px-6 py-4 font-semibold text-slate-700">
                                <div class="flex items-center gap-2">
                                    <i data-lucide="calendar"
                                       class="h-4 w-4 text-slate-400"></i>
                                    Date
                                </div>
                            </th>
                            <td class="px-6 py-4 font-medium text-slate-700">
                                {{ $transaction->created_at->format('M j, Y, h:i A') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Total area -->
            <div
                 class="relative mt-8 flex items-center justify-between overflow-hidden rounded-2xl border border-indigo-100 bg-indigo-50 p-6">
                <div class="bg-vibrant-600 absolute right-0 top-0 -mr-8 -mt-8 h-32 w-32 rounded-full opacity-5 blur-2xl">
                </div>
                <span class="relative z-10 text-xs font-bold uppercase tracking-widest text-indigo-800">Total Amount</span>
                <span
                      class="font-heading relative z-10 text-3xl font-extrabold text-indigo-950">&#8358;{{ number_format($transaction->amount, 2) }}</span>
            </div>

            <div class="relative z-10 mt-8 rounded-xl border border-slate-100 bg-slate-50 py-4 text-center shadow-sm">
                <p class="text-sm font-semibold text-slate-500">Thank you for choosing 360Verify!</p>
            </div>

            <div class="mt-8 flex items-center justify-center space-x-2 text-center opacity-40 grayscale">
                <i data-lucide="shield-check"
                   class="h-5 w-5 text-indigo-950"></i>
                <span class="font-heading text-sm font-bold tracking-widest text-indigo-950">360VERIFY</span>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="no-print mt-4 flex w-full flex-col items-center justify-center gap-4 sm:flex-row">
            <button onclick="window.print()"
                    class="flex w-full items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-6 py-3 font-bold text-slate-700 shadow-sm transition-colors hover:border-indigo-200 hover:bg-slate-50 hover:text-indigo-600 sm:w-auto">
                <i data-lucide="printer"
                   class="h-5 w-5"></i>
                Print Receipt
            </button>
            <button id="downloadButton"
                    class="flex w-full items-center justify-center gap-2 rounded-xl border border-indigo-700 bg-indigo-600 px-8 py-3 font-bold text-white shadow-md shadow-indigo-200 transition-colors hover:bg-indigo-700 sm:w-auto">
                <i data-lucide="download"
                   class="h-5 w-5"></i>
                Download
            </button>
            <button id="shareButton"
                    class="flex w-full items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-6 py-3 font-bold text-slate-700 shadow-sm transition-colors hover:border-emerald-200 hover:bg-slate-50 hover:text-emerald-600 sm:w-auto">
                <i data-lucide="share-2"
                   class="h-5 w-5"></i>
                Share
            </button>
        </div>

    </div>

@endsection

@push('scripts')
    <script>
        const transactionId = '{{ strtoupper($transaction->referenceId) }}';
        const shareButton = document.getElementById('shareButton');
        const downloadButton = document.getElementById('downloadButton');
        const receiptElement = document.getElementById('receipt');

        shareButton.addEventListener('click', async () => {
            try {
                const originalTransform = receiptElement.style.transform;
                receiptElement.style.transform = 'none'; // Ensure no scaling during capture

                const canvas = await html2canvas(receiptElement, {
                    scale: 2,
                    useCORS: true,
                    logging: false,
                    backgroundColor: '#ffffff'
                });

                receiptElement.style.transform = originalTransform;

                const imageData = canvas.toDataURL('image/png', 1.0);
                const receiptName = `receipt_${transactionId}_${new Date().toISOString().split('T')[0]}.png`;

                if (navigator.canShare && navigator.canShare({
                        files: [new File([], '')]
                    })) {
                    const file = new File([await (await fetch(imageData)).blob()], receiptName, {
                        type: 'image/png'
                    });
                    await navigator.share({
                        files: [file],
                        title: 'Transaction Receipt',
                        text: 'Here is the transaction receipt from 360Verify.',
                    });
                }
            } catch (error) {
                console.error('Error sharing the receipt:', error);
            }
        });

        downloadButton.addEventListener('click', async () => {
            try {
                const originalTransform = receiptElement.style.transform;
                receiptElement.style.transform = 'none'; // Ensure no scaling during capture

                const receiptName = `receipt_${transactionId}_${new Date().toISOString().split('T')[0]}.png`;
                const canvas = await html2canvas(receiptElement, {
                    scale: 2,
                    useCORS: true,
                    logging: false,
                    backgroundColor: '#ffffff'
                });

                receiptElement.style.transform = originalTransform;

                const imageData = canvas.toDataURL('image/png', 1.0);
                const downloadLink = document.createElement('a');
                downloadLink.href = imageData;
                downloadLink.download = receiptName;
                downloadLink.click();
            } catch (error) {
                console.error('Error downloading the receipt:', error);
            }
        });
    </script>
@endpush
