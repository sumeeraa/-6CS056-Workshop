@csrf

<x-form-input
    name="name"
    label="Course Name"
    :value="$course?->name"
    required
/>

<x-form-textarea
    name="description"
    label="Course Description"
    :value="$course?->description"
/>

<x-form-input
    name="duration"
    label="Duration (Days)"
    type="number"
    :value="$course?->duration"
    required
    min="1"
/>

<x-form-input
    name="fee"
    label="Course Fee"
    type="number"
    :value="$course?->fee"
    required
    min="0"
    step="0.01"
/>

<div class="mb-5">
    <label for="difficulty"
           class="mb-2 block text-sm font-semibold text-gray-700">
        Difficulty <span class="text-red-500">*</span>
    </label>

    <select
        name="difficulty"
        id="difficulty"
        required
        @class([
            'w-full rounded-lg border bg-white px-4 py-3 text-gray-700 outline-none transition focus:ring-2',
            'border-red-400 focus:border-red-400 focus:ring-red-100' => $errors->has('difficulty'),
            'border-gray-300 focus:border-blue-400 focus:ring-blue-100' => !$errors->has('difficulty'),
        ])
    >
        <option value="">Select Difficulty</option>

        @foreach (['Easy', 'Medium', 'Hard'] as $level)
            <option value="{{ $level }}"
                @selected(old('difficulty', $course?->difficulty) === $level)>
                {{ $level }}
            </option>
        @endforeach
    </select>

    @error('difficulty')
        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
    @enderror
</div>

<div class="mb-6">
    <label for="is_active"
           class="mb-2 block text-sm font-semibold text-gray-700">
        Course Status <span class="text-red-500">*</span>
    </label>

    <select
        name="is_active"
        id="is_active"
        required
        @class([
            'w-full rounded-lg border bg-white px-4 py-3 text-gray-700 outline-none transition focus:ring-2',
            'border-red-400 focus:border-red-400 focus:ring-red-100' => $errors->has('is_active'),
            'border-gray-300 focus:border-blue-400 focus:ring-blue-100' => !$errors->has('is_active'),
        ])
    >
        <option value="1" @selected((string) old('is_active', $course?->is_active ?? 1) === '1')>
            Active
        </option>

        <option value="0" @selected((string) old('is_active', $course?->is_active ?? 1) === '0')>
            Inactive
        </option>
    </select>

    @error('is_active')
        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
    @enderror
</div>

<div class="flex flex-wrap gap-3">
    <button
        type="submit"
        class="rounded-lg bg-blue-600 px-6 py-3 font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-300 cursor-pointer"
    >
        {{ $course?->exists ? 'Update Course' : 'Create Course' }}
    </button>

    <a href="{{ route('courses.index') }}"
       class="rounded-lg border border-gray-300 bg-white px-6 py-3 font-semibold text-gray-700 transition hover:bg-gray-100">
        Cancel
    </a>
</div>
