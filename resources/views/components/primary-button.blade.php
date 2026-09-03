<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-5 py-2.5 bg-[#0AB600] border border-[#0AB600] rounded-lg font-semibold text-sm text-white tracking-wide hover:bg-[#089A00] hover:border-[#089A00] focus:outline-none focus:ring-2 focus:ring-[#0AB600] focus:ring-offset-2 active:bg-[#065F00] transition ease-in-out duration-150 cursor-pointer shadow-none']) }}>
    {{ $slot }}
</button>
