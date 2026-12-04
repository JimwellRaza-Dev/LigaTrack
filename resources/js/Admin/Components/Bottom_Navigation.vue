<template>
    <nav
        class="fixed inset-x-0 bottom-0 z-20 border-t border-border bg-surface px-2 pt-1.5 pb-[calc(0.375rem+env(safe-area-inset-bottom))] md:hidden"
        aria-label="Main"
    >
        <ul class="grid auto-cols-fr grid-flow-col">
            <li v-for="item in items" :key="item.key" class="min-w-0">
                <a
                    :href="item.link"
                    :class="[linkBase, current === item.key ? linkActive : linkIdle]"
                    :aria-current="current === item.key ? 'page' : null"
                >
                    <span
                        :class="[
                            iconBase,
                            current === item.key ? 'bg-primary-subtle text-primary' : '',
                        ]"
                    >
                        <svg
                            viewBox="0 0 24 24"
                            class="size-5.5"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                            v-html="item.icon"
                        ></svg>
                    </span>
                    <span class="w-full truncate text-center">{{ item.label }}</span>
                </a>
            </li>
        </ul>
    </nav>
</template>

<script>
export default {
    name: 'BottomNavigation',
    props: {
        activePage: { type: String, default: 'dashboard' },
    },
    data() {
        return {
            linkBase:
                'flex min-w-0 flex-col items-center gap-0.5 rounded-lg px-0.5 py-1 text-[0.7rem] [-webkit-tap-highlight-color:transparent] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary',
            linkActive: 'font-semibold text-text',
            linkIdle: 'font-medium text-muted',
            iconBase:
                'grid h-7.5 w-full max-w-13 place-items-center rounded-full transition-colors motion-reduce:transition-none',
            items: [
                {
                    key: 'dashboard',
                    label: 'Dashboard',
                    link: '/dashboard',
                    icon: '<path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />',
                },
                {
                    key: 'users',
                    label: 'Users',
                    link: '/users',
                    icon: '<circle cx="9" cy="8" r="4"/><path d="M2 21c0-4 3-7 7-7s7 3 7 7"/><path d="M16 4a4 4 0 010 8"/><path d="M22 21c0-3-2-5.5-5-6.5"/>',
                },
                {
                    key: 'leagues',
                    label: 'Leagues',
                    link: '/leagues',
                    icon: '<path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 0 1 3 3h-15a3 3 0 0 1 3-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 0 1-.982-3.172M9.497 14.25a7.454 7.454 0 0 0 .981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 0 0 7.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 0 0 2.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 0 1 2.916.52 6.003 6.003 0 0 1-5.395 4.972m0 0a6.726 6.726 0 0 1-2.749 1.35m0 0a6.772 6.772 0 0 1-3.044 0" />',
                },
                {
                    key: 'settings',
                    label: 'Settings',
                    link: '/settings',
                    icon: '<path d="M4 6h8M18 6h2M4 12h2M12 12h8M4 18h10M20 18h0"/><circle cx="15" cy="6" r="2"/><circle cx="9" cy="12" r="2"/><circle cx="17" cy="18" r="2"/>',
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