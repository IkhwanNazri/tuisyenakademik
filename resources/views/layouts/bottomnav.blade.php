<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">

<div class="fixed bottom-8 left-1/2 -translate-x-1/2 w-auto z-[9999] md:hidden ">
    <div class="bg-[#212020] rounded-[45px] border border-white/5 py-3 px-8 flex justify-center items-center gap-8 relative overflow-hidden">
        
        <a href="#kelas" onclick="setActive(this)" class="nav-item flex flex-col items-center gap-1.5 group relative z-10 transition-all active:scale-90">
            <div class="icon-box w-12 h-12 rounded-full flex items-center justify-center transition-all duration-300 bg-[#EBFF54]">
                <i class="fas fa-graduation-cap text-xl text-[#212020]"></i>
            </div>
            <span class="text-[9px] font-black text-white uppercase tracking-widest">Kelas</span>
        </a>

  <a href="javascript:void(0)" onclick="toggleJadualModal()" class="nav-item flex flex-col items-center gap-1.5 group relative z-10 transition-all active:scale-90">
    <div class="icon-box w-12 h-12 rounded-full flex items-center justify-center transition-all duration-300">
        <i class="fas fa-calendar-alt text-xl text-white"></i>
    </div>
    <span class="text-[9px] font-black text-white uppercase tracking-widest">Jadual</span>
</a>

        <a href="{{ route('login') }}" onclick="setActive(this)" class="nav-item flex flex-col items-center gap-1.5 group relative z-10 transition-all active:scale-90">
            <div class="icon-box w-12 h-12 rounded-full flex items-center justify-center transition-all duration-300">
                <i class="fas fa-user text-xl text-white"></i>
            </div>
            <span class="text-[9px] font-black text-white uppercase tracking-widest">Log In</span>
        </a>

    </div>
</div>
</nav>