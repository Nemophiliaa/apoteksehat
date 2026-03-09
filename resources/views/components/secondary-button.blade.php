<button {{ $attributes->merge([
    'type' => 'button', 
    'class' => 'inline-flex items-center justify-center px-6 py-3 bg-white border-2 border-[#3771C8] text-[#3771C8] font-semibold rounded-lg
                hover:bg-[#F0F9FF] transition-all duration-200 transform hover:scale-105 active:scale-95
                focus:outline-none focus:ring-2 focus:ring-[#3771C8] focus:ring-offset-2
                disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:scale-100'
]) }}>
    {{ $slot }}
</button>
