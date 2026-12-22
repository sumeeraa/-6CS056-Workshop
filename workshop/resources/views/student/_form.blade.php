@csrf

<x-form-input
    name="name"
    label="Student Name"
    :value="$student?->name"
    required
/>

<x-form-input
    name="email"
    label="Email Address"
    type="email"
    :value="$student?->email"
    required
/>

<x-form-input
    name="phone"
    label="Phone Number"
    :value="$student?->phone"
    required
/>

<x-form-textarea
    name="address"
    label="Address"
    :value="$student?->address"
/>

<x-form-input
    name="date_of_birth"
    label="Date of Birth"
    type="date"
    :value="$student?->date_of_birth?->format('Y-m-d')"
    required
/>

<div class="flex flex-wrap gap-3">

    <button
        type="submit"
        class="rounded-lg bg-blue-600 px-6 py-3 font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-300 cursor-pointer"
    >
        {{ $student?->exists ? 'Update Student' : 'Create Student' }}
    </button>

    <a href="{{ route('students.index') }}"
       class="rounded-lg border border-gray-300 bg-white px-6 py-3 font-semibold text-gray-700 transition hover:bg-gray-100">
        Cancel
    </a>

</div>
