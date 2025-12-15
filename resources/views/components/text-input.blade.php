@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-0 border-b-2 border-black shadow-sm']) }}>

{{-- dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600dark:focus:ring-indigo-600 --}}
