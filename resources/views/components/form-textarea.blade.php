@props(['name', 'label', 'value' => ''])

<div class="form-group mb-4">
    <label for="{{ $name }}" class="block text-sm font-medium text-gray-700 mb-1.5">{{ $label }}</label>
    <textarea id="{{ $name }}" name="{{ $name }}" {{ $attributes }}
            class="block w-full px-3.5 py-2.5 bg-white text-gray-900 text-sm rounded-md border {{ $errors->has('description') ? 'border-red-500 focus:border-red-500 focus:ring-red-500' : 'border-gray-300 focus:border-blue-500 focus:ring-blue-500' }} focus:outline-none focus:ring-2 transition">
            {{ old($name, 
            $value) }}
    </textarea>
    @error($name)
        <p class="error mt-1.5 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>