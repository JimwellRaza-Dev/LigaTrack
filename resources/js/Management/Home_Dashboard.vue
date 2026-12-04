<template>
    <div class="flex flex-col gap-6">
        <!-- Stat cards -->
        <section class="grid grid-cols-2 gap-3 md:grid-cols-4 md:gap-4">
            <div class="rounded-2xl border border-border bg-surface p-4">
                <div class="text-xs text-muted">Divisions</div>
                <div class="mt-2 text-2xl font-bold md:text-3xl">0</div>
            </div>
            <div class="rounded-2xl border border-border bg-surface p-4">
                <div class="text-xs text-muted">Teams</div>
                <div class="mt-2 text-2xl font-bold md:text-3xl">00</div>
            </div>
            <div class="rounded-2xl border border-border bg-surface p-4">
                <div class="text-xs text-muted">Players</div>
                <div class="mt-2 text-2xl font-bold md:text-3xl">000</div>
            </div>
            <div class="rounded-2xl border border-border bg-surface p-4">
                <div class="text-xs text-muted">Matches played</div>
                <div class="mt-2 text-2xl font-bold md:text-3xl">000</div>
            </div>
        </section>

        <h2 class="text-base font-bold">Junior Division</h2>

        <section class="grid grid-cols-1 gap-4 lg:grid-cols-[2fr_1fr]">
            <!-- Standings -->
            <div class="rounded-2xl border border-border bg-surface p-4 lg:col-start-1 lg:row-start-1">
                <div class="flex items-center justify-between pb-3">
                    <h3 class="text-sm font-semibold">Standings</h3>
                    <a href="#" class="text-xs text-primary hover:text-primary-hover">View full table</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[360px] border-collapse text-sm">
                        <thead>
                            <tr class="text-left text-xs text-muted">
                                <th scope="col" class="w-8 py-2 pr-2 font-medium">#</th>
                                <th scope="col" class="py-2 pr-2 font-medium">Team</th>
                                <th scope="col" class="py-2 pr-2 font-medium">P</th>
                                <th scope="col" class="py-2 pr-2 font-medium">W</th>
                                <th scope="col" class="py-2 pr-2 font-medium">L</th>
                                <th scope="col" class="py-2 font-medium">Pts</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="border-t border-border">
                                <td class="py-3 pr-2">1</td><td class="py-3 pr-2">Team A</td>
                                <td class="py-3 pr-2">0</td><td class="py-3 pr-2">0</td><td class="py-3 pr-2">0</td>
                                <td class="py-3 font-bold">00</td>
                            </tr>
                            <tr class="border-t border-border">
                                <td class="py-3 pr-2">2</td><td class="py-3 pr-2">Team B</td>
                                <td class="py-3 pr-2">0</td><td class="py-3 pr-2">0</td><td class="py-3 pr-2">0</td>
                                <td class="py-3 font-bold">00</td>
                            </tr>
                            <tr class="border-t border-border">
                                <td class="py-3 pr-2">3</td><td class="py-3 pr-2">Team C</td>
                                <td class="py-3 pr-2">0</td><td class="py-3 pr-2">0</td><td class="py-3 pr-2">0</td>
                                <td class="py-3 font-bold">00</td>
                            </tr>
                            <tr class="border-t border-border">
                                <td class="py-3 pr-2">4</td><td class="py-3 pr-2">Team D</td>
                                <td class="py-3 pr-2">0</td><td class="py-3 pr-2">0</td><td class="py-3 pr-2">0</td>
                                <td class="py-3 font-bold">00</td>
                            </tr>
                            <tr class="border-t border-border">
                                <td class="py-3 pr-2">5</td><td class="py-3 pr-2">Team E</td>
                                <td class="py-3 pr-2">0</td><td class="py-3 pr-2">0</td><td class="py-3 pr-2">0</td>
                                <td class="py-3 font-bold">00</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Recent results -->
            <div class="rounded-2xl border border-border bg-surface p-4 lg:col-start-1 lg:row-start-2">
                <h3 class="pb-3 text-sm font-semibold">Recent results</h3>
                <ul>
                    <li class="grid grid-cols-[1fr_auto_1fr] items-center gap-3 border-t border-border py-3 text-sm">
                        <span class="truncate">Team A</span>
                        <b class="whitespace-nowrap">0 – 0</b>
                        <span class="truncate text-right">Team B</span>
                    </li>
                    <li class="grid grid-cols-[1fr_auto_1fr] items-center gap-3 border-t border-border py-3 text-sm">
                        <span class="truncate">Team C</span>
                        <b class="whitespace-nowrap">0 – 0</b>
                        <span class="truncate text-right">Team D</span>
                    </li>
                    <li class="grid grid-cols-[1fr_auto_1fr] items-center gap-3 border-t border-border py-3 text-sm">
                        <span class="truncate">Team E</span>
                        <b class="whitespace-nowrap">0 – 0</b>
                        <span class="truncate text-right">Team F</span>
                    </li>
                </ul>
            </div>

            <!-- Upcoming matches (right column, spans both rows) -->
            <div class="rounded-2xl border border-border bg-surface p-4 lg:col-start-2 lg:row-span-2 lg:row-start-1">
                <h3 class="pb-3 text-sm font-semibold">Upcoming matches</h3>
                <ul class="flex flex-col gap-3">
                    <li class="rounded-xl bg-bg p-3">
                        <div class="text-xs text-muted">Sat, 00 Mon · 00:00</div>
                        <div class="mt-1 text-sm font-semibold">Team A vs Team B</div>
                    </li>
                    <li class="rounded-xl bg-bg p-3">
                        <div class="text-xs text-muted">Sat, 00 Mon · 00:00</div>
                        <div class="mt-1 text-sm font-semibold">Team C vs Team D</div>
                    </li>
                    <li class="rounded-xl bg-bg p-3">
                        <div class="text-xs text-muted">Sun, 00 Mon · 00:00</div>
                        <div class="mt-1 text-sm font-semibold">Team E vs Team F</div>
                    </li>
                </ul>
            </div>
        </section>
    </div>
</template>