<footer id="kontak" class="bg-primary px-4 py-8 text-white md:px-10 md:py-12">
    <div class="mx-auto w-full max-w-[1200px] md:px-8">
        <div class="md:hidden">
            <p class="font-title text-[18px] font-bold leading-[26px] text-white">{{ $namaPerpustakaan }}</p>
            <p class="mt-1 font-body text-[14px] leading-5 text-primary-container">{{ $namaSekolah }} &middot; Jl. Pendidikan No. 14, Bandung</p>
            <p class="mb-1 mt-1 pb-5 pt-1 font-body text-[14px] leading-5 text-primary-container">perpus@sman1harapan.sch.id &middot; (022) 555-0142</p>
            <div class="border-t border-white/20 pt-4">
                <p class="font-label text-[13px] font-bold leading-[18px] text-white">Didukung oleh OurLibrary</p>
            </div>
        </div>

        <div class="hidden md:block">
            <div class="grid grid-cols-3 gap-8 border-b border-white/20 pb-8">
                <div class="flex flex-col gap-1">
                    <p class="font-title text-[18px] font-bold leading-[26px] text-white">{{ $namaPerpustakaan }}</p>
                    <p class="mt-1 font-body text-[14px] leading-5 text-primary-container">{{ $namaSekolah }}</p>
                    <p class="mt-1 pt-1 font-body text-[14px] leading-5 text-primary-container">Jl. Pendidikan No. 14, Kel. Sukamaju, Kota Bandung 40123</p>
                </div>

                <div class="flex flex-col gap-1">
                    <p class="font-label text-[15px] font-bold leading-5 text-white">Jam buka</p>
                    <p class="mt-1 pt-1 font-body text-[14px] leading-5 text-primary-container">Senin &ndash; Kamis: 07.00 &ndash; 15.30 WIB</p>
                    <p class="mt-1 font-body text-[14px] leading-5 text-primary-container">Jumat: 07.00 &ndash; 14.30 WIB</p>
                    <p class="mt-1 font-body text-[14px] leading-5 text-primary-container">Sabtu: 08.00 &ndash; 12.00 WIB</p>
                </div>

                <div class="flex flex-col gap-1">
                    <p class="font-label text-[15px] font-bold leading-5 text-white">Kontak perpustakaan</p>
                    <p class="mt-1 pt-1 font-body text-[14px] leading-5 text-primary-container">Email: perpus@sman1harapan.sch.id</p>
                    <p class="mt-1 font-body text-[14px] leading-5 text-primary-container">Telepon: (022) 555-0142</p>
                    <p class="mt-1 font-body text-[14px] leading-5 text-primary-container">Meja Sirkulasi: Lantai 1 Gedung Utama</p>
                </div>
            </div>

            <div class="flex items-center justify-between gap-4 pt-6">
                <p class="font-body text-[14px] leading-5 text-primary-container">Hak cipta {{ $namaPerpustakaan }} {{ $namaSekolah }}.</p>
                <p class="font-label text-[13px] font-bold leading-[18px] text-white">Didukung oleh OurLibrary</p>
            </div>
        </div>
    </div>
</footer>
