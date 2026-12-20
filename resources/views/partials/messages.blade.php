
{{-- Success message --}}
@if(session('success'))
    <div class="mb-6 flex items-start gap-3 rounded-xl border border-green-200 bg-green-50 p-4 shadow-sm">

        <div class="flex-shrink-0 w-8 h-8 rounded-full bg-green-100 flex items-center justify-center">
            <span class="text-green-700 font-bold">✓</span>
        </div>

        <div>
            <p class="text-sm font-semibold text-green-800">
                Success
            </p>

            <p class="text-sm text-green-700 mt-1">
                {{ session('success') }}
            </p>
        </div>

    </div>
@endif

{{-- Validation errors --}}
@if($errors->any())
    <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 shadow-sm">

        <div class="flex items-start gap-3">

            <div class="flex-shrink-0 w-8 h-8 rounded-full bg-red-100 flex items-center justify-center">
                <span class="text-red-700 font-bold">!</span>
            </div>

            <div class="flex-1">
                <p class="text-sm font-semibold text-red-800">
                    Please correct the following errors:
                </p>

                <ul class="list-disc list-inside mt-2 space-y-1 text-sm text-red-700">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>

        </div>

    </div>
@endif
