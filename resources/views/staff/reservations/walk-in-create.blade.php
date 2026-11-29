<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-xl font-semibold text-gray-800">
                Sonel Hotel - Create Walk-in Reservation
            </h2>

            <a href="{{ route('staff.reservations.index') }}"
               class="rounded-lg bg-gray-600 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-700">
                Back to Reservations
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">

            @if ($errors->any())
                <div class="mb-6 rounded-lg border border-red-300 bg-red-50 p-4 text-red-700">
                    <p class="font-semibold">Please check the following:</p>
                    <ul class="mt-2 list-inside list-disc text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="rounded-xl bg-white p-6 shadow-sm sm:p-8">

                <form method="POST"
                      action="{{ route('staff.reservations.walk-in.store') }}"
                      id="walkInForm"
                      data-availability-url="{{ route('staff.reservations.available-rooms') }}"
                      data-old-room="{{ old('room_id', '') }}">
                    @csrf

                    <div class="mb-6">
                        <h3 class="text-lg font-bold text-gray-800">
                            Guest Information
                        </h3>
                        <p class="mt-1 text-sm text-gray-500">
                            Enter the details of the walk-in guest.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                        <div class="md:col-span-2">
                            <label for="full_name" class="mb-1 block text-sm font-medium text-gray-700">
                                Full Name <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="full_name" id="full_name"
                                   value="{{ old('full_name') }}" required maxlength="255"
                                   class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                   placeholder="Enter guest full name">
                        </div>

                        <div>
                            <label for="email" class="mb-1 block text-sm font-medium text-gray-700">
                                Email Address
                            </label>
                            <input type="email" name="email" id="email"
                                   value="{{ old('email') }}" maxlength="255"
                                   class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                   placeholder="guest@email.com">
                        </div>

                        <div>
                            <label for="contact_number" class="mb-1 block text-sm font-medium text-gray-700">
                                Contact Number
                            </label>
                            <input type="text" name="contact_number" id="contact_number"
                                   value="{{ old('contact_number') }}" maxlength="30"
                                   class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                   placeholder="Enter contact number">
                        </div>

                        <div class="md:col-span-2">
                            <label for="address" class="mb-1 block text-sm font-medium text-gray-700">
                                Address
                            </label>
                            <textarea name="address" id="address" rows="2" maxlength="1000"
                                      class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                      placeholder="Enter guest address">{{ old('address') }}</textarea>
                        </div>
                    </div>

                    <hr class="my-8">

                    <div class="mb-6">
                        <h3 class="text-lg font-bold text-gray-800">
                            Reservation Details
                        </h3>
                        <p class="mt-1 text-sm text-gray-500">
                            Choose the room and reservation schedule.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                        <div>
                            <label for="check_in" class="mb-1 block text-sm font-medium text-gray-700">
                                Check-in Date <span class="text-red-500">*</span>
                            </label>
                            <input type="date" name="check_in" id="check_in"
                                   value="{{ old('check_in') }}"
                                   min="{{ now()->toDateString() }}" required
                                   class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <p class="mt-1 text-xs text-gray-500">
                                Standard check-in time: 2:00 PM
                            </p>
                        </div>

                        <div>
                            <label for="check_out" class="mb-1 block text-sm font-medium text-gray-700">
                                Check-out Date <span class="text-red-500">*</span>
                            </label>
                            <input type="date" name="check_out" id="check_out"
                                   value="{{ old('check_out') }}"
                                   min="{{ now()->toDateString() }}" required
                                   class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <p class="mt-1 text-xs text-gray-500">
                                Standard check-out time: 12:00 PM
                            </p>
                        </div>

                        <div>
                            <label for="guest_count" class="mb-1 block text-sm font-medium text-gray-700">
                                Number of Guests <span class="text-red-500">*</span>
                            </label>
                            <input type="number" name="guest_count" id="guest_count"
                                   value="{{ old('guest_count', 1) }}"
                                   min="1" max="20" required
                                   class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div class="md:col-span-2">
                            <label class="mb-2 block text-sm font-medium text-gray-700">
                                Air Conditioning <span class="text-red-500">*</span>
                            </label>

                            <div class="flex flex-wrap gap-6">
                                <label class="inline-flex items-center gap-2">
                                    <input type="radio" name="has_aircon" value="1"
                                           {{ old('has_aircon', '0') == '1' ? 'checked' : '' }}
                                           required
                                           class="border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                    <span class="text-sm text-gray-700">With Aircon</span>
                                </label>

                                <label class="inline-flex items-center gap-2">
                                    <input type="radio" name="has_aircon" value="0"
                                           {{ old('has_aircon', '0') == '0' ? 'checked' : '' }}
                                           required
                                           class="border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                    <span class="text-sm text-gray-700">Without Aircon</span>
                                </label>
                            </div>
                        </div>

                        <div class="md:col-span-2">
                            <label for="room_id" class="mb-1 block text-sm font-medium text-gray-700">
                                Select Room <span class="text-red-500">*</span>
                            </label>

                            <select name="room_id" id="room_id" required disabled
                                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 disabled:bg-gray-100">
                                <option value="">Select your dates and room preferences first</option>
                            </select>

                            <p id="roomHelp" class="mt-2 text-sm text-gray-500">
                                Select check-in, check-out, guest count, and aircon option to see matching rooms.
                            </p>

                            <div id="roomSummary" class="mt-3 hidden rounded-lg border border-gray-200 bg-gray-50 p-3 text-sm"></div>

                            <div class="mt-3 flex flex-wrap gap-4 text-xs">
                                <span class="flex items-center gap-1 text-green-700">
                                    <span class="h-2 w-2 rounded-full bg-green-500"></span>
                                    Available
                                </span>
                                <span class="flex items-center gap-1 text-red-700">
                                    <span class="h-2 w-2 rounded-full bg-red-500"></span>
                                    Occupied
                                </span>
                                <span class="flex items-center gap-1 text-gray-600">
                                    <span class="h-2 w-2 rounded-full bg-gray-400"></span>
                                    Unavailable
                                </span>
                            </div>
                        </div>

                        <div class="md:col-span-2">
                            <div class="rounded-lg border border-amber-200 bg-amber-50 p-4">
                                <p class="font-semibold text-amber-800">
                                    Selected Room Price
                                </p>
                                <p id="selectedRoomPrice" class="mt-1 text-xl font-bold text-amber-900">
                                    ₱0.00
                                </p>
                                <p class="text-xs text-amber-700">
                                    Nightly rate. Final billing is calculated by the reservation system.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 rounded-lg border border-blue-200 bg-blue-50 p-4">
                        <p class="text-sm font-semibold text-blue-800">
                            Important Reminder
                        </p>
                        <p class="mt-1 text-sm text-blue-700">
                            The system will check room capacity, availability, and room pricing.
                            Occupied rooms will remain visible but cannot be selected.
                            The reservation will be approved automatically and a billing record
                            will be created.
                        </p>
                    </div>

                    <div class="mt-8 flex flex-wrap justify-end gap-3">
                        <a href="{{ route('staff.reservations.index') }}"
                           class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                            Cancel
                        </a>

                        <button type="submit" id="submitReservation" disabled
                                class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-50">
                            Create Walk-in Reservation
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('walkInForm');
            const checkIn = document.getElementById('check_in');
            const checkOut = document.getElementById('check_out');
            const guestCount = document.getElementById('guest_count');
            const roomSelect = document.getElementById('room_id');
            const roomHelp = document.getElementById('roomHelp');
            const roomSummary = document.getElementById('roomSummary');
            const roomPrice = document.getElementById('selectedRoomPrice');
            const submitButton = document.getElementById('submitReservation');

            const availabilityUrl = form.dataset.availabilityUrl;
            const oldRoomId = form.dataset.oldRoom;

            let requestNumber = 0;

            function getAirconValue() {
                return document.querySelector('input[name="has_aircon"]:checked')?.value;
            }

            function formatPrice(value) {
                return new Intl.NumberFormat('en-PH', {
                    style: 'currency',
                    currency: 'PHP'
                }).format(Number(value || 0));
            }

            function resetRooms(message) {
                roomSelect.innerHTML = '<option value="">No room selected</option>';
                roomSelect.disabled = true;
                submitButton.disabled = true;
                roomPrice.textContent = '₱0.00';
                roomHelp.textContent = message;
                roomSummary.classList.add('hidden');
            }

            async function loadRooms() {
                const currentRequest = ++requestNumber;

                const aircon = getAirconValue();

                if (!checkIn.value || !checkOut.value || !guestCount.value || aircon === undefined) {
                    resetRooms('Complete the reservation details to view matching rooms.');
                    return;
                }

                if (checkOut.value <= checkIn.value) {
                    resetRooms('Check-out date must be later than check-in date.');
                    return;
                }

                if (Number(guestCount.value) < 1 || Number(guestCount.value) > 20) {
                    resetRooms('Guest count must be between 1 and 20.');
                    return;
                }

                resetRooms('Checking room availability...');
                roomHelp.textContent = 'Checking room availability...';

                const params = new URLSearchParams({
                    check_in: checkIn.value,
                    check_out: checkOut.value,
                    guest_count: guestCount.value,
                    has_aircon: aircon
                });

                try {
                    const response = await fetch(`${availabilityUrl}?${params.toString()}`, {
                        headers: {
                            'Accept': 'application/json'
                        }
                    });

                    if (currentRequest !== requestNumber) {
                        return;
                    }

                    if (!response.ok) {
                        throw new Error('Unable to load room availability.');
                    }

                    const data = await response.json();
                    const rooms = data.rooms || [];

                    roomSelect.innerHTML = '<option value="">Select a room</option>';

                    let availableCount = 0;
                    let occupiedCount = 0;
                    let unavailableCount = 0;

                    rooms.forEach(room => {
                        const option = document.createElement('option');
                        const conflict = Number(room.conflicts) > 0;
                        const roomUnavailable = room.room_status !== 'available';

                        let status;

                        if (roomUnavailable) {
                            status = 'Unavailable';
                            unavailableCount++;
                        } else if (conflict) {
                            status = 'Occupied';
                            occupiedCount++;
                        } else {
                            status = 'Available';
                            availableCount++;
                        }

                        option.value = room.id;
                        option.disabled = conflict || roomUnavailable;

                        option.textContent =
                            `Room ${room.room_number} - ${room.room_type}` +
                            ` | Capacity: ${room.capacity}` +
                            ` | ${formatPrice(room.nightly_rate)}/night` +
                            ` | ${status}`;

                        option.dataset.price = room.nightly_rate || 0;

                        if (
                            String(room.id) === String(oldRoomId) &&
                            !option.disabled
                        ) {
                            option.selected = true;
                        }

                        roomSelect.appendChild(option);
                    });

                    roomSelect.disabled = rooms.length === 0;

                    roomHelp.textContent = rooms.length
                        ? 'Choose an available room. Occupied and unavailable rooms cannot be selected.'
                        : 'No matching rooms found for the selected details.';

                    roomSummary.classList.remove('hidden');
                    roomSummary.textContent =
                        `Matching rooms: ${rooms.length} | ` +
                        `Available: ${availableCount} | ` +
                        `Occupied: ${occupiedCount} | ` +
                        `Unavailable: ${unavailableCount}`;

                    if (rooms.length === 0) {
                        roomSelect.innerHTML = '<option value="">No matching rooms found</option>';
                    }

                    updateSelectedPrice();

                } catch (error) {
                    if (currentRequest !== requestNumber) {
                        return;
                    }

                    resetRooms('Could not load rooms. Please try again.');
                    console.error(error);
                }
            }

            function updateSelectedPrice() {
                const selectedOption = roomSelect.options[roomSelect.selectedIndex];

                if (!selectedOption || !selectedOption.value || selectedOption.disabled) {
                    roomPrice.textContent = '₱0.00';
                    submitButton.disabled = true;
                    return;
                }

                roomPrice.textContent = formatPrice(selectedOption.dataset.price);
                submitButton.disabled = false;
            }

            checkIn.addEventListener('change', function () {
                checkOut.min = checkIn.value || "{{ now()->toDateString() }}";

                if (checkOut.value && checkOut.value <= checkIn.value) {
                    checkOut.value = '';
                }

                loadRooms();
            });

            checkOut.addEventListener('change', loadRooms);
            guestCount.addEventListener('input', loadRooms);
            roomSelect.addEventListener('change', updateSelectedPrice);

            document.querySelectorAll('input[name="has_aircon"]').forEach(input => {
                input.addEventListener('change', loadRooms);
            });

            loadRooms();
        });
    </script>
</x-app-layout>
