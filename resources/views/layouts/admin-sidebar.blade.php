<!-- Navigation Links with Active State Differentiation -->
<nav class="flex-1 px-4 py-6 space-y-1.5">
    <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-2.5 rounded-lg text-sm font-bold transition {{ request()->routeIs('admin.dashboard') ? 'bg-zinc-900 text-white font-semibold shadow-inner border border-zinc-800' : 'text-slate-300 hover:bg-zinc-900 hover:text-white' }}">
        Dashboard
    </a>
    <a href="{{ route('admin.users.index') }}" class="flex items-center px-4 py-2.5 rounded-lg text-sm font-bold transition {{ request()->routeIs('admin.users*') ? 'bg-zinc-900 text-white font-semibold shadow-inner border border-zinc-800' : 'text-slate-300 hover:bg-zinc-900 hover:text-white' }}">
        Users Management
    </a>
    <a href="{{ route('admin.services.index') }}" class="flex items-center px-4 py-2.5 rounded-lg text-sm font-bold transition {{ request()->routeIs('admin.services*') ? 'bg-zinc-900 text-white font-semibold shadow-inner border border-zinc-800' : 'text-slate-300 hover:bg-zinc-900 hover:text-white' }}">
        Services Management
    </a>
    <a href="{{ route('admin.products.index') }}" class="flex items-center px-4 py-2.5 rounded-lg text-sm font-bold transition {{ request()->routeIs('admin.products*') ? 'bg-zinc-900 text-white font-semibold shadow-inner border border-zinc-800' : 'text-slate-300 hover:bg-zinc-900 hover:text-white' }}">
        Products Management
    </a>
    <a href="{{ route('admin.get-classes.index') }}" class="flex items-center px-4 py-2.5 rounded-lg text-sm font-bold transition {{ request()->routeIs('admin.get-classes*') ? 'bg-zinc-900 text-white font-semibold shadow-inner border border-zinc-800' : 'text-slate-300 hover:bg-zinc-900 hover:text-white' }}">
        Classes Management
    </a>
    <a href="{{ route('admin.class-bookings.index') }}" class="flex items-center px-4 py-2.5 rounded-lg text-sm font-bold transition {{ request()->routeIs('admin.class-bookings*') ? 'bg-zinc-900 text-white font-semibold shadow-inner border border-zinc-800' : 'text-slate-300 hover:bg-zinc-900 hover:text-white' }}">
        Class Bookings
    </a>
    <a href="{{ route('admin.instructor-applications.index') }}" class="flex items-center px-4 py-2.5 rounded-lg text-sm font-bold transition {{ request()->routeIs('admin.instructor-applications*') ? 'bg-zinc-900 text-white font-semibold shadow-inner border border-zinc-800' : 'text-slate-300 hover:bg-zinc-900 hover:text-white' }}">
        Instructor Requests
    </a>
    <a href="{{ route('admin.services.requests') }}" class="flex items-center px-4 py-2.5 rounded-lg text-sm font-bold transition {{ request()->routeIs('admin.services.requests') ? 'bg-zinc-900 text-white font-semibold shadow-inner border border-zinc-800' : 'text-slate-300 hover:bg-zinc-900 hover:text-white' }}">
        Services Requests
    </a>
    <a href="{{ route('admin.categories.index') }}" class="flex items-center px-4 py-2.5 rounded-lg text-sm font-bold transition {{ request()->routeIs('admin.categories*') ? 'bg-zinc-900 text-white font-semibold shadow-inner border border-zinc-800' : 'text-slate-300 hover:bg-zinc-900 hover:text-white' }}">
        Category Management
    </a>
    <a href="{{ route('admin.orders.index') }}" class="flex items-center px-4 py-2.5 rounded-lg text-sm font-bold transition {{ request()->routeIs('admin.orders*') ? 'bg-zinc-900 text-white font-semibold shadow-inner border border-zinc-800' : 'text-slate-300 hover:bg-zinc-900 hover:text-white' }}">
        Orders Management
    </a>
    <a href="{{ route('admin.specializations.index') }}" class="flex items-center px-4 py-2.5 rounded-lg text-sm font-bold transition {{ request()->routeIs('admin.specializations*') ? 'bg-zinc-900 text-white font-semibold shadow-inner border border-zinc-800' : 'text-slate-300 hover:bg-zinc-900 hover:text-white' }}">
        Specialization Management
    </a>
    <a href="{{ route('admin.news.index') }}" class="flex items-center px-4 py-2.5 rounded-lg text-sm font-bold transition {{ request()->routeIs('admin.news.*') ? 'bg-zinc-900 text-white font-semibold shadow-inner border border-zinc-800' : 'text-slate-300 hover:bg-zinc-900 hover:text-white' }}">
        News Management
    </a>
    <a href="{{ route('admin.newsletters') }}" class="flex items-center px-4 py-2.5 rounded-lg text-sm font-bold transition {{ request()->routeIs('admin.newsletters*') ? 'bg-zinc-900 text-white font-semibold shadow-inner border border-zinc-800' : 'text-slate-300 hover:bg-zinc-900 hover:text-white' }}">
        Newsletter
    </a>
    <a href="{{ route('admin.inquiries.index') }}" class="flex items-center px-4 py-2.5 rounded-lg text-sm font-bold transition {{ request()->routeIs('admin.inquiries*') ? 'bg-zinc-900 text-white font-semibold shadow-inner border border-zinc-800' : 'text-slate-300 hover:bg-zinc-900 hover:text-white' }}">
        Inquiries
    </a>
    <a href="{{ route('admin.site-setting.index') }}" class="flex items-center px-4 py-2.5 rounded-lg text-sm font-bold transition {{ request()->routeIs('admin.site-setting*') ? 'bg-zinc-900 text-white font-semibold shadow-inner border border-zinc-800' : 'text-slate-300 hover:bg-zinc-900 hover:text-white' }}">
        Site Settings
    </a>
    
</nav>