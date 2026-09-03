@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-[#E5E7EB] text-[#111827] focus:border-[#0AB600] focus:ring-[#0AB600] rounded-lg shadow-none transition-colors']) }}>
