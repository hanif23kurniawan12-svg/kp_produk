<x-app-layout>
    <x-slot name="title">
        Gooey Text Morphing Demo
    </x-slot>

    <div class="py-12 bg-gray-50 dark:bg-gray-900 min-h-[60vh] flex flex-col items-center justify-center">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-3xl font-extrabold text-gray-900 dark:text-white mb-6">
                Gooey Text Morphing Component Demo
            </h1>
            <p class="text-lg text-gray-600 dark:text-gray-400 mb-12">
                This is a vanilla JS & CSS SVG filter implementation converted to a Laravel Blade component.
            </p>

            <div class="h-[200px] flex items-center justify-center bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-8">
                <x-gooey-text 
                    :texts="['Design', 'Engineering', 'Is', 'Awesome']" 
                    :morphTime="1" 
                    :cooldownTime="0.25" 
                    className="font-bold" 
                    textClassName="text-brand-800"
                />
            </div>
            
            <div class="mt-8 text-left max-w-xl mx-auto">
                <h3 class="font-semibold text-gray-800 dark:text-gray-200 mb-2">Usage in Blade:</h3>
                <pre class="bg-gray-800 text-gray-200 rounded-lg p-4 text-sm overflow-x-auto"><code>&lt;x-gooey-text 
    :texts="['Design', 'Engineering', 'Is', 'Awesome']" 
    :morphTime="1" 
    :cooldownTime="0.25" 
    className="font-bold" 
    textClassName="text-brand-800"
/&gt;</code></pre>
            </div>
        </div>
    </div>
</x-app-layout>
