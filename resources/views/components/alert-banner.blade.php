@if (session('success'))
    <div role="status" class="mb-6 rounded-2xl bg-[#DCFCE7] px-5 py-4 text-sm text-[#14532D]">
        <p class="font-semibold">Berhasil</p>
        <p class="mt-0.5">{{ session('success') }}</p>
    </div>
@endif

@if (session('status'))
    <div role="status" class="mb-6 rounded-2xl bg-[#DCFCE7] px-5 py-4 text-sm text-[#14532D]">
        <p class="font-semibold">Informasi</p>
        <p class="mt-0.5">{{ session('status') }}</p>
    </div>
@endif

@if (session('info'))
    <div role="status" class="mb-6 rounded-2xl bg-[#DBE4E5] px-5 py-4 text-sm text-[#003A3E]">
        <p class="font-semibold">Informasi</p>
        <p class="mt-0.5">{{ session('info') }}</p>
    </div>
@endif

@if (session('warning'))
    <div role="alert" class="mb-6 rounded-2xl bg-[#FEF3C7] px-5 py-4 text-sm text-[#78350F]">
        <p class="font-semibold">Perhatian</p>
        <p class="mt-0.5">{{ session('warning') }}</p>
    </div>
@endif

@if (session('error'))
    <div role="alert" class="mb-6 rounded-2xl bg-[#FFDAD6] px-5 py-4 text-sm text-[#93000A]">
        <p class="font-semibold">Terjadi Kesalahan</p>
        <p class="mt-0.5">{{ session('error') }}</p>
    </div>
@endif

@if ($errors->any())
    <div role="alert" class="mb-6 rounded-2xl bg-[#FFDAD6] px-5 py-4 text-sm text-[#93000A]">
        <p class="font-semibold">Periksa kembali data yang dimasukkan:</p>
        <ul class="mt-1.5 list-disc space-y-1 pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
