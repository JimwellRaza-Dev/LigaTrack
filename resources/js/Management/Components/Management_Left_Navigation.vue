<template>
    <aside
        class="fixed inset-y-0 left-0 z-20 hidden w-62 flex-col gap-6 border-r border-border bg-surface px-3.5 py-5 md:flex"
        aria-label="Sidebar"
    >
        <div
            class="flex items-center gap-2.5 rounded-lg px-2 py-1 text-text focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
        >
            <img :src="logo" alt="LigaTrack-logo" class="rounded-lg size-8">
            <span class="text-[1.05rem] font-semibold tracking-tight">LigaTrack</span>
        </div>

        <nav class="min-h-0 flex-1 overflow-y-auto" aria-label="Main">
            <ul class="grid gap-1">
                <li v-for="item in items" :key="item.key">
                    <a
                        :href="item.link"
                        :class="[linkBase, current === item.key ? linkActive : linkIdle]"
                        :aria-current="current === item.key ? 'page' : null"
                    >
                        <svg
                            viewBox="0 0 24 24"
                            class="size-5 shrink-0"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                            v-html="item.icon"
                        ></svg>
                        <span class="truncate">{{ item.label }}</span>
                    </a>
                </li>
            </ul>
        </nav>

        
    </aside>
</template>

<script>
export default {
    name: 'LeftNavigation',
    props: {
        activePage: { type: String, default: 'Home' },
        logo: { type: String, default: 'Images/Components/LigaTrack-Logo-bg.jpg'}
    },
    data() {
        return {
            linkBase:
                'flex items-center gap-3 rounded-lg px-3 py-2.5 text-[0.95rem] font-medium transition-colors motion-reduce:transition-none focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary',
            linkActive: 'bg-primary text-on-primary',
            linkIdle: 'text-muted hover:bg-primary-subtle hover:text-text',
            items: [
                {
                    key: 'home',
                    label: 'Home',
                    link: '/home',
                    icon: '<path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />',
                },
                {
                    key: 'leagues',
                    label: 'Leagues',
                    link: '/leagues',
                    icon: `<path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 0 1 3 3h-15a3 3 0 0 1 3-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 
                        0a7.454 7.454 0 0 1-.982-3.172M9.497 14.25a7.454 7.454 0 0 0 .981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 0 0 7.73 9.728M5.25 
                        4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 0 0 2.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 0 1 2.916.52 6.003 6.003 0 0 1-5.395 4.972m0 0a6.726 6.726 0 0 1-2.749 1.35m0 0a6.772 6.772 0 0 1-3.044 0" />`,
                },
                {
                    key: 'teams',
                    label: 'Teams',
                    link: '/teams',
                    icon: '<path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />',
                },
                {
                    key: 'players',
                    label: 'Players',
                    link: '/players',
                    icon: `<path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 
                        21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />`,
                },
                {
                    key: 'profile',
                    label: 'Profile',
                    link: '/profile',
                    icon: '<path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />',
                },
            ],
        };
    },
    computed: {
        current() {
            return this.activePage.toLowerCase();
        },
    },
};
</script>
