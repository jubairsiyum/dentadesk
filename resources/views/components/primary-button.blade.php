<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 bg-[#1674C8] border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-[#0D5EA8] focus:bg-[#0D5EA8] active:bg-[#084C87] focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
