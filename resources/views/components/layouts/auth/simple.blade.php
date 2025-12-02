<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
        <style>
            .gradient-spark { background: linear-gradient(135deg, #FF6B6B 0%, #FF8E53 50%, #FFA500 100%); }
            .gradient-auth-bg { background: linear-gradient(135deg, #667eea 0%, #764ba2 25%, #f093fb 50%, #4facfe 75%, #00f2fe 100%); }
            .btn-primary { background: linear-gradient(135deg, #FF6B6B 0%, #FF8E53 100%); }
            .btn-primary:hover { background: linear-gradient(135deg, #FF5252 0%, #FF7A3D 100%); }
        </style>
    </head>
    <body class="min-h-screen antialiased">
        <div class="gradient-auth-bg flex min-h-svh flex-col items-center justify-center gap-6 p-6 md:p-10">
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl w-full max-w-md p-8">
                <a href="{{ route('home') }}" class="flex flex-col items-center gap-2 font-medium mb-6" wire:navigate>
                    <span class="text-4xl mb-2">🎬</span>
                    <span class="text-2xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-orange-500 to-pink-500">Spark</span>
                    <span class="text-sm text-gray-600 dark:text-gray-400">Find the Spark. The easiest way to ignite your night out.</span>
                </a>
                <div class="flex flex-col gap-6">
                    {{ $slot }}
                </div>
            </div>
        </div>
        @fluxScripts
    </body>
</html>
