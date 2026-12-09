@props([
    'texts' => [],
    'morphTime' => 1,
    'cooldownTime' => 0.25,
    'className' => '',
    'textClassName' => ''
])

@php
    $uniqueId = 'gooey-' . uniqid();
    
    // Determine horizontal alignment based on textClassName
    $alignClass = 'justify-center';
    $spanAlignClass = 'text-center left-0 right-0 whitespace-nowrap';
    if (str_contains($textClassName, 'text-left')) {
        $alignClass = 'justify-start';
        $spanAlignClass = 'text-left left-0 whitespace-nowrap';
    } elseif (str_contains($textClassName, 'text-right')) {
        $alignClass = 'justify-end';
        $spanAlignClass = 'text-right right-0 whitespace-nowrap';
    }

    // Detect if the user passed a custom text size to prevent style collision
    $hasCustomTextSize = false;
    $words = explode(' ', $textClassName);
    foreach ($words as $word) {
        if (str_starts_with($word, 'text-') && !in_array($word, ['text-left', 'text-right', 'text-center', 'text-justify', 'text-white', 'text-black', 'text-foreground', 'text-background', 'text-brand-800'])) {
            $hasCustomTextSize = true;
            break;
        }
    }
    
    $defaultSizeClass = $hasCustomTextSize ? '' : 'text-6xl md:text-[60pt]';
    $defaultColorClass = (str_contains($textClassName, 'text-white') || str_contains($textClassName, 'text-brand')) ? '' : 'text-gray-900 dark:text-white';
@endphp

<div id="{{ $uniqueId }}" class="relative {{ $className }}">
    {{-- SVG Filter for the Gooey Blur-threshold effect --}}
    <svg class="absolute h-0 w-0" aria-hidden="true" focusable="false">
        <defs>
            <filter id="threshold-{{ $uniqueId }}">
                <feColorMatrix
                    in="SourceGraphic"
                    type="matrix"
                    values="1 0 0 0 0
                            0 1 0 0 0
                            0 0 1 0 0
                            0 0 0 255 -140"
                />
            </filter>
        </defs>
    </svg>

    {{-- Text container using the SVG filter --}}
    <div class="w-full h-full relative flex items-center {{ $alignClass }}" style="filter: url(#threshold-{{ $uniqueId }})">
        <span class="absolute inline-block select-none {{ $spanAlignClass }} {{ $defaultSizeClass }} {{ $defaultColorClass }} {{ $textClassName }} text1 transform -translate-y-1/2 top-1/2"></span>
        <span class="absolute inline-block select-none {{ $spanAlignClass }} {{ $defaultSizeClass }} {{ $defaultColorClass }} {{ $textClassName }} text2 transform -translate-y-1/2 top-1/2"></span>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const container = document.getElementById('{{ $uniqueId }}');
        if (!container) return;

        const texts = @json($texts);
        const morphTime = {{ $morphTime }};
        const cooldownTime = {{ $cooldownTime }};

        const text1El = container.querySelector('.text1');
        const text2El = container.querySelector('.text2');

        let textIndex = texts.length - 1;
        let time = new Date();
        let morph = 0;
        let cooldown = cooldownTime;

        // Initialize text elements
        if (texts.length > 0) {
            text1El.textContent = texts[textIndex % texts.length];
            text2El.textContent = texts[(textIndex + 1) % texts.length];
        }

        const setMorph = (fraction) => {
            if (text1El && text2El) {
                text2El.style.filter = `blur(${Math.min(8 / fraction - 8, 100)}px)`;
                text2El.style.opacity = `${Math.pow(fraction, 0.4) * 100}%`;

                fraction = 1 - fraction;
                text1El.style.filter = `blur(${Math.min(8 / fraction - 8, 100)}px)`;
                text1El.style.opacity = `${Math.pow(fraction, 0.4) * 100}%`;
            }
        };

        const doCooldown = () => {
            morph = 0;
            if (text1El && text2El) {
                text2El.style.filter = "";
                text2El.style.opacity = "100%";
                text1El.style.filter = "";
                text1El.style.opacity = "0%";
            }
        };

        const doMorph = () => {
            morph -= cooldown;
            cooldown = 0;
            let fraction = morph / morphTime;

            if (fraction > 1) {
                cooldown = cooldownTime;
                fraction = 1;
            }

            setMorph(fraction);
        };

        function animate() {
            requestAnimationFrame(animate);
            const newTime = new Date();
            const shouldIncrementIndex = cooldown > 0;
            const dt = (newTime.getTime() - time.getTime()) / 1000;
            time = newTime;

            cooldown -= dt;

            if (cooldown <= 0) {
                if (shouldIncrementIndex) {
                    textIndex = (textIndex + 1) % texts.length;
                    if (text1El && text2El) {
                        text1El.textContent = texts[textIndex % texts.length];
                        text2El.textContent = texts[(textIndex + 1) % texts.length];
                    }
                }
                doMorph();
            } else {
                doCooldown();
            }
        }

        if (texts.length > 0) {
            animate();
        }
    });
</script>
