<div class="flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
    <div
        class="w-full max-w-sm p-4 bg-white border border-gray-200 rounded-lg shadow sm:p-6 md:p-8 white:bg-white-800 dark:border-gray-700">
        {{ $slot }}
    </div>
</div>


@push('styles')
    <style>
        .custom-background {
            /*min-height: 100vh;
                /* background-image: url('{{ asset('images/background.png') }}'); */
            /* background-size: cover;
                background-position: center; */
        }
    </style>
@endpush
