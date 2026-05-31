<x-app-layout>
    <x-slot name="header">
        <h2 class="font-syne font-black text-xl md:text-2xl tracking-tight text-white uppercase">
            {{ __('Katalog Motor Custom') }}
        </h2>
    </x-slot>

    <div class="py-10 bg-[#0A0A0B]" style="min-height: 100vh;">
        <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-10">
            
            <div class="rounded-3xl bg-zinc-950 border border-zinc-900 shadow-[0_15px_40px_rgba(0,0,0,0.5)] overflow-hidden p-8" data-aos="fade-up">
                
                <!-- Table Header Panel -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6 mb-8 pb-6 border-b border-zinc-900">
                    <div>
                        <h3 class="font-syne font-black text-lg uppercase text-white tracking-wide">List Karya Builder</h3>
                        <p class="text-[10px] text-zinc-500 font-bold tracking-widest uppercase">BBQ Ride '26 Custom Exhibition Database</p>
                    </div>
                    
                    <a href="{{ route('katalog.create') }}" class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl text-xs font-bold uppercase tracking-widest text-black bg-amber-500 hover:bg-amber-400 shadow-[0_4px_15px_rgba(245,158,11,0.2)] hover:shadow-[0_4px_25px_rgba(245,158,11,0.3)] transition-all duration-300 transform hover:-translate-y-0.5">
                        + TAMBAH DATA MOTOR
                    </a>
                </div>

                <!-- Custom Table Grid -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-zinc-900">
                                <th class="pb-4 text-[10px] font-bold text-zinc-500 uppercase tracking-widest text-center w-16">No</th>
                                <th class="pb-4 text-[10px] font-bold text-zinc-500 uppercase tracking-widest">Nama Builder</th>
                                <th class="pb-4 text-[10px] font-bold text-zinc-500 uppercase tracking-widest">Jenis Kendaraan / Style</th>
                                <th class="pb-4 text-[10px] font-bold text-zinc-500 uppercase tracking-widest text-center w-48">Opsi Sistem</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-900">
                            @forelse ($katalogs as $item)
                                <tr class="group hover:bg-zinc-900/20 transition-all duration-300">
                                    <td class="py-5 text-center text-sm font-bold text-zinc-500 font-syne">{{ $loop->iteration }}</td>
                                    
                                    <td class="py-5">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-xl bg-amber-500/5 border border-amber-500/20 flex items-center justify-center text-amber-400 font-syne text-sm font-bold group-hover:bg-amber-500/10 group-hover:border-amber-500/30 transition-all duration-300">
                                                {{ strtoupper(substr($item->nama_pembuat, 0, 2)) }}
                                            </div>
                                            <div>
                                                <p class="text-sm font-bold text-zinc-100 group-hover:text-amber-400 transition-colors duration-300">{{ $item->nama_pembuat }}</p>
                                                <p class="text-[9px] text-zinc-600 font-bold uppercase tracking-widest mt-0.5">Verified Builder</p>
                                            </div>
                                        </div>
                                    </td>
                                    
                                    <td class="py-5">
                                        <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-red-500/10 text-red-400 text-xs font-bold tracking-wide uppercase border border-red-500/20 group-hover:bg-red-500/20 group-hover:text-red-300 transition-all duration-300">
                                            🏍 {{ $item->jenis_kendaraan }}
                                        </div>
                                    </td>
                                    
                                    <td class="py-5 text-center">
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="{{ route('katalog.edit', $item->id) }}" class="inline-flex items-center justify-center px-4 py-2 rounded-lg text-[10px] font-bold uppercase tracking-widest text-amber-400 bg-amber-500/5 border border-amber-500/10 hover:bg-amber-500 hover:text-black hover:border-amber-500 transition-all duration-300">
                                                EDIT
                                            </a>
                                            
                                            <form action="{{ route('katalog.destroy', $item->id) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center justify-center px-4 py-2 rounded-lg text-[10px] font-bold uppercase tracking-widest text-rose-500 bg-rose-500/5 border border-rose-500/10 hover:bg-rose-600 hover:text-white hover:border-rose-600 transition-all duration-300" onclick="return confirm('Hapus data {{ $item->nama_pembuat }}?')">
                                                    HAPUS
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-20 text-center">
                                        <div class="max-w-md mx-auto space-y-3">
                                            <span class="text-4xl inline-block animate-bounce">🏍️</span>
                                            <h4 class="font-syne font-black text-base uppercase text-zinc-400 tracking-wider">Belum Ada Karya Motor</h4>
                                            <p class="text-xs text-zinc-600">Database pameran kosong. Silakan tambah data motor builder baru dengan mengeklik tombol di kanan atas.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>