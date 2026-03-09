<button {{ $attributes->merge([
    'type' => 'submit',
    'class' => 'w-full px-5.5 py-2.5 relative overflow-hidden rounded-lg text-white text-lg font-semibold flex items-center justify-center text-center cursor focus:ring-indigo-500',
    'style' => 'background-color:#00b3f8; box-shadow:0px 2px 10px 0 rgba(0,179,248,0.1),0px 4px 10px 0 rgba(0,179,248,0.15),0px 8px 15px 0 rgba(0,114,248,0.3),0px 20px 30px 0 rgba(0,114,248,0.3); transition: all 300ms ease-in-out;'
]) }}
onmouseover="this.style.transform='scale(1.01)'; this.style.filter='brightness(1.1)';"
onmouseout="this.style.transform='scale(1)'; this.style.filter='brightness(1)';"
>
    {{ $slot }}
</button>
