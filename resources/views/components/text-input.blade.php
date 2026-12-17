@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-gray-300 focus:border-[#1674C8] focus:ring-[#1674C8] rounded-md shadow-sm']) }}>
