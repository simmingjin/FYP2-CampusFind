
<x-app-layout>
    @section('title', 'QR Code Collection Scanner')
    <link rel="icon" type="image/svg+xml" href="{{ asset('logo.svg') }}">
    <div class="max-w-5xl mx-auto py-10 px-4">
        <title>@yield('title') </title>

        <h1 class="text-3xl font-bold text-green-700 mb-3">
            QR Code Collection Scanner
        </h1>

        <p class="text-gray-600 mb-6">
            Scan a student's approved collection QR Code
            to verify their claim.
        </p>

        {{-- Scanner --}}
        <div class="bg-white shadow rounded-xl p-6">

            <h2 class="text-xl font-bold mb-4">
                Scan QR Code
            </h2>

            <div
                id="qr-reader"
                class="w-full max-w-lg mx-auto overflow-hidden rounded-lg">
            </div>

            <div class="flex flex-wrap justify-center gap-3 mt-6">

                <button
                    type="button"
                    id="start-scan"
                    class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-lg">
                    Start Camera
                </button>

                <button
                    type="button"
                    id="stop-scan"
                    disabled
                    class="bg-gray-500 text-white px-5 py-2 rounded-lg disabled:opacity-50">
                    Stop Camera
                </button>

            </div>

            <div
                id="scan-message"
                class="mt-5 p-4 rounded-lg bg-gray-100 text-gray-700 text-center"
                role="status"
                aria-live="polite">
                Camera is not started. Click Start Camera to begin.
            </div>

        </div>

        {{-- Verification Result --}}
        <div
            id="verification-result"
            class="hidden bg-white shadow rounded-xl p-6 mt-6">

            <h2 class="text-xl font-bold text-green-700 mb-4">
                QR Code Verification Result
            </h2>

            <div class="space-y-3">

                <p><strong>Student Name:</strong>
                    <span id="student-name"></span>
                </p>

                <p><strong>Student Email:</strong>
                    <span id="student-email"></span>
                </p>

                <p><strong>Item Name:</strong>
                    <span id="item-name"></span>
                </p>

                <p><strong>Item Location:</strong>
                    <span id="item-location"></span>
                </p>

                <p><strong>Claim Status:</strong>
                    <span id="claim-status"></span>
                </p>

                <p><strong>Collection Status:</strong>
                    <span id="collection-status"></span>
                </p>

            </div>

            <div class="mt-5">
                <span class="inline-block bg-green-100 text-green-800 px-3 py-2 rounded-lg font-semibold">
                    Valid QR Code
                </span>
            </div>

            {{-- Confirm Collection --}}
            <div id="collection-action" class="hidden mt-6">

                <button
                    type="button"
                    id="confirm-collection"
                    class="bg-green-600 hover:bg-green-700 text-white px-5 py-3 rounded-lg font-semibold">
                    Confirm Collection
                </button>

                <p class="text-sm text-gray-500 mt-2">
                    Only confirm after the student has physically received the item.
                </p>

            </div>

            {{-- Collection Success --}}
            <div
                id="collection-success"
                class="hidden mt-5 bg-green-100 text-green-800 p-4 rounded-lg">
            </div>


{{-- Custom Collection Confirmation Modal --}}
<div
    id="collection-confirm-modal"
    class="hidden fixed inset-0 z-[200] flex items-center justify-center bg-black/60 p-4"
>
    <div class="w-full max-w-md rounded-2xl bg-white p-7 shadow-2xl">

        <div class="mx-auto mb-5 flex h-16 w-16 items-center justify-center rounded-full bg-amber-100">
            <svg class="h-8 w-8 text-amber-600"
                 fill="none"
                 stroke="currentColor"
                 viewBox="0 0 24 24">
                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M12 9v3m0 4h.01M10.3 3.86L1.82 18a2 2 0 001.7 3h16.96a2 2 0 001.7-3L13.7 3.86a2 2 0 00-3.4 0z"/>
            </svg>
        </div>

        <div class="text-center">
            <h2 class="text-2xl font-bold text-gray-900">
                Confirm Item Collection
            </h2>

            <p class="mt-3 text-sm leading-6 text-gray-600">
                Are you sure the student has physically received this item?
                Please confirm only after handing the item to the student.
            </p>
        </div>

        <div class="mt-7 flex flex-col-reverse gap-3 sm:flex-row">

            <button
                type="button"
                id="cancel-collection-confirm"
                class="flex-1 rounded-xl bg-gray-100 px-4 py-3 font-semibold text-gray-700 hover:bg-gray-200"
            >
                Not Yet
            </button>

            <button
                type="button"
                id="approve-collection-confirm"
                class="flex-1 rounded-xl bg-emerald-700 px-4 py-3 font-semibold text-white hover:bg-emerald-800"
            >
                Yes, Confirm Collection
            </button>

        </div>
    </div>
</div>


        </div>

    </div>

    @vite(['resources/js/app.js'])

     <script>
        document.addEventListener('DOMContentLoaded', function () {

            const startButton = document.getElementById('start-scan');
            const stopButton = document.getElementById('stop-scan');
            const message = document.getElementById('scan-message');

            const resultPanel = document.getElementById('verification-result');

            const verifyUrl = @json(route('admin.qr-scanner.verify'));
            const confirmUrl = @json(route('admin.qr-scanner.confirm'));

            const confirmButton = document.getElementById('confirm-collection');
            const collectionAction = document.getElementById('collection-action');
            const collectionSuccess = document.getElementById('collection-success');

            // Custom collection confirmation modal elements
            const confirmationModal = document.getElementById('collection-confirm-modal');
            const cancelConfirmation = document.getElementById('cancel-collection-confirm');
            const approveConfirmation = document.getElementById('approve-collection-confirm');

            let scanner = null;
            let isScanning = false;
            let isVerifying = false;
            let scannedToken = null;

            // Start camera
            startButton.addEventListener('click', async function () {

                if (isScanning || isVerifying) return;

                if (!window.Html5Qrcode) {
                    message.textContent = 'QR Scanner library is not loaded.';
                    return;
                }

                resultPanel.classList.add('hidden');
                message.style.removeProperty('background-color');
                message.style.removeProperty('color');
                message.style.removeProperty('border');
                message.className = 'mt-5 p-4 rounded-lg bg-gray-100 text-gray-700 text-center';

                try {

                    scanner = new window.Html5Qrcode('qr-reader');

                    await scanner.start(
                        { facingMode: 'environment' },
                        {
                            fps: 10,
                            qrbox: { width: 250, height: 250 }
                        },
                        async function (decodedText) {

                            if (isVerifying) return;

                            isVerifying = true;

                            message.textContent =
                                'QR Code detected. Verifying with CampusFind...';

                            await stopCamera();

                            await verifyQRCode(decodedText);
                        }
                    );

                    isScanning = true;
                    startButton.disabled = true;
                    stopButton.disabled = false;

                    message.textContent =
                        'Camera is active. Please scan a QR Code.';

                } catch (error) {

                    message.textContent =
                        'Unable to start camera. Please check camera permission and HTTPS connection.';

                    console.error(error);
                }
            });

            // Stop camera
            async function stopCamera() {

                if (!scanner || !isScanning) return;

                try {
                    await scanner.stop();
                    await scanner.clear();

                } catch (error) {
                    console.error(error);

                } finally {
                    isScanning = false;
                    startButton.disabled = false;
                    stopButton.disabled = true;
                }
            }

            stopButton.addEventListener('click', stopCamera);

            // Verify QR Code
            async function verifyQRCode(token) {

                try {

                    const csrfToken = document
                        .querySelector('meta[name="csrf-token"]')
                        ?.getAttribute('content');

                    if (!csrfToken) {
                        throw new Error('CSRF token not found. Please refresh the page.');
                    }

                    const response = await fetch(verifyUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        credentials: 'same-origin',
                        body: JSON.stringify({
                            token: token.trim()
                        })
                    });

                    const data = await response.json();

                    if (!response.ok || !data.success) {

                        resultPanel.classList.add('hidden');

                        message.textContent =
                            data.message || 'QR Code verification failed.';

                        message.className =
                            'mt-5 p-4 rounded-lg bg-red-100 text-red-700 text-center';

                        return;
                    }

                    const claim = data.claim;

                    scannedToken = token.trim();

                    document.getElementById('student-name').textContent =
                        claim.student_name;

                    document.getElementById('student-email').textContent =
                        claim.student_email;

                    document.getElementById('item-name').textContent =
                        claim.item_name;

                    document.getElementById('item-location').textContent =
                        claim.item_location;

                    document.getElementById('claim-status').textContent =
                        claim.claim_status;

                    document.getElementById('collection-status').textContent =
                        claim.collection_status;

                    resultPanel.classList.remove('hidden');

                    collectionSuccess.classList.add('hidden');
                    collectionAction.classList.remove('hidden');

                    confirmButton.disabled = false;
                    confirmButton.textContent = 'Confirm Collection';

                    message.textContent =
                        'QR Code verified successfully!';

                    message.className =
                        'mt-5 p-4 rounded-lg bg-green-100 text-green-700 text-center';

                } catch (error) {

                    message.textContent =
                        error.message || 'Unable to verify QR Code.';

                    message.className =
                        'mt-5 p-4 rounded-lg bg-red-100 text-red-700 text-center';

                    console.error(error);

                } finally {
                    isVerifying = false;
                }
            }

            // Open the custom confirmation modal (instead of browser window.confirm)
            confirmButton.addEventListener('click', function () {
                if (!scannedToken) return;
                confirmationModal.classList.remove('hidden');
            });

            // Cancel: close the modal without changing collection status
            cancelConfirmation.addEventListener('click', function () {
                confirmationModal.classList.add('hidden');
            });

            // Close the modal when the dark backdrop is clicked
            confirmationModal.addEventListener('click', function (event) {
                if (event.target === confirmationModal) {
                    confirmationModal.classList.add('hidden');
                }
            });

            // Confirm item collection after the user clicks the modal's confirmation button
            approveConfirmation.addEventListener('click', async function () {

                if (!scannedToken) return;

                confirmButton.disabled = true;
                approveConfirmation.disabled = true;
                approveConfirmation.textContent = 'Processing...';

                try {

                    const csrfToken = document
                        .querySelector('meta[name="csrf-token"]')
                        ?.getAttribute('content');

                    if (!csrfToken) {
                        throw new Error('CSRF token not found. Please refresh the page.');
                    }

                    const response = await fetch(confirmUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        credentials: 'same-origin',
                        body: JSON.stringify({
                            token: scannedToken
                        })
                    });

                    const data = await response.json();

                    if (!response.ok) {
                        throw new Error(
                            data.message || 'Collection confirmation failed.'
                        );
                    }

                    // Close the custom modal and hide the full verification card
                    confirmationModal.classList.add('hidden');
                    resultPanel.classList.add('hidden');

                    // Show the successful collection message in cyan
                    message.textContent =
                        (data.message || 'Item collection confirmed successfully.') +
                        (data.collected_at ? ' Collected At: ' + data.collected_at : '');

                    message.className = 'mt-5 p-4 rounded-lg text-center font-semibold';
                    message.style.setProperty('background-color', '#CFFAFE', 'important');
                    message.style.setProperty('color', '#155E75', 'important');
                    message.style.setProperty('border', '1px solid #A5F3FC', 'important');

                    // The backend has already updated collection_status and collected_at.
                    scannedToken = null;

                } catch (error) {

                    confirmationModal.classList.add('hidden');
                    confirmButton.disabled = false;
                    confirmButton.textContent = 'Confirm Collection';

                    message.textContent = error.message || 'Collection confirmation failed.';
                    message.className = 'mt-5 p-4 rounded-lg bg-red-100 text-red-700 text-center';
                    message.style.removeProperty('background-color');
                    message.style.removeProperty('color');
                    message.style.removeProperty('border');

                } finally {

                    approveConfirmation.disabled = false;
                    approveConfirmation.textContent = 'Yes, Confirm Collection';

                }
            });

        });
    </script>

</x-app-layout>
