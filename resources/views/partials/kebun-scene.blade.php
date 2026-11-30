{{-- Ilustrasi kebun sawit untuk latar. Membutuhkan partials.palm-symbol di halaman yang sama. --}}
<svg class="scene" viewBox="0 0 800 900" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <defs>
        <linearGradient id="sc-sky" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" stop-color="#3f9be6"/><stop offset=".45" stop-color="#9fd2f2"/><stop offset="1" stop-color="#dff0e0"/>
        </linearGradient>
        <radialGradient id="sc-sun" cx=".8" cy=".12" r=".5">
            <stop offset="0" stop-color="#fff" stop-opacity=".9"/><stop offset="1" stop-color="#fff" stop-opacity="0"/>
        </radialGradient>
        <linearGradient id="sc-ground" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" stop-color="#2f8a4c"/><stop offset="1" stop-color="#06301F"/>
        </linearGradient>
    </defs>
    <rect width="800" height="900" fill="url(#sc-sky)"/>
    <rect width="800" height="900" fill="url(#sc-sun)"/>
    <path d="M0 520 C120 490 220 510 320 495 C430 478 560 510 800 488 L800 900 L0 900 Z" fill="#5fae78" opacity=".55"/>
    <g style="color:#5aa874;opacity:.75">
        <use class="palm" href="#palm" x="-20" y="470" width="140" height="210" style="animation-delay:-1s"/>
        <use class="palm" href="#palm" x="90" y="480" width="140" height="210" style="animation-delay:-3s"/>
        <use class="palm" href="#palm" x="210" y="470" width="140" height="210" style="animation-delay:-2s"/>
        <use class="palm" href="#palm" x="330" y="482" width="140" height="210" style="animation-delay:-4s"/>
        <use class="palm" href="#palm" x="450" y="470" width="140" height="210" style="animation-delay:-1.5s"/>
        <use class="palm" href="#palm" x="570" y="480" width="140" height="210" style="animation-delay:-3.5s"/>
        <use class="palm" href="#palm" x="690" y="470" width="140" height="210" style="animation-delay:-2.5s"/>
    </g>
    <rect y="650" width="800" height="250" fill="url(#sc-ground)" opacity=".55"/>
    <g style="color:#2a7d47">
        <use class="palm" href="#palm" x="-60" y="520" width="230" height="345" style="animation-delay:-2s"/>
        <use class="palm" href="#palm" x="110" y="540" width="230" height="345" style="animation-delay:-4s"/>
        <use class="palm" href="#palm" x="300" y="520" width="230" height="345" style="animation-delay:-1s"/>
        <use class="palm" href="#palm" x="490" y="540" width="230" height="345" style="animation-delay:-3s"/>
        <use class="palm" href="#palm" x="650" y="520" width="230" height="345" style="animation-delay:-5s"/>
    </g>
    <rect y="760" width="800" height="140" fill="url(#sc-ground)"/>
    <g style="color:#0b4a2a">
        <use class="palm" href="#palm" x="-90" y="590" width="320" height="480" style="animation-delay:-1.2s"/>
        <use class="palm" href="#palm" x="200" y="620" width="320" height="480" style="animation-delay:-3.2s"/>
        <use class="palm" href="#palm" x="500" y="590" width="320" height="480" style="animation-delay:-2.2s"/>
    </g>
</svg>
