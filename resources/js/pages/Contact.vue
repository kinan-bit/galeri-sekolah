<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import { Clock, Mail, MapPin, Phone } from '@lucide/vue';
import { computed } from 'vue';
import SocialLinks from '@/components/public/SocialLinks.vue';
import albums from '@/routes/albums';
import gallery from '@/routes/gallery';
import type { School } from '@/types';

const page = usePage();
const school = computed(() => page.props.school as School);
</script>

<template>
    <Head title="Kontak">
        <meta
            name="description"
            :content="`Alamat, telepon, email, peta lokasi, dan media sosial ${school.name}. Hubungi kami untuk informasi sekolah.`"
        />
    </Head>

    <section class="border-b border-border/70 bg-muted/30">
        <div
            class="mx-auto w-full max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16"
        >
            <p
                class="text-xs font-semibold tracking-[0.18em] text-primary uppercase"
            >
                Kontak
            </p>
            <h1 class="mt-2 text-3xl font-black tracking-tight sm:text-4xl">
                Mari terhubung dengan kami
            </h1>
            <p
                class="mt-3 max-w-2xl text-sm leading-relaxed text-muted-foreground sm:text-base"
            >
                Punya pertanyaan tentang kegiatan, penerimaan siswa, atau kerja
                sama? Silakan hubungi sekolah melalui salah satu kanal di bawah
                ini.
            </p>
        </div>
    </section>

    <section class="mx-auto w-full max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="grid gap-6 lg:grid-cols-[1fr_1.3fr]">
            <div class="space-y-4">
                <div
                    class="rounded-2xl border border-border/70 bg-card p-5 shadow-sm"
                >
                    <span
                        class="inline-flex size-10 items-center justify-center rounded-xl bg-primary/10 text-primary"
                    >
                        <MapPin class="size-5" />
                    </span>
                    <h2 class="mt-3 font-bold">Alamat sekolah</h2>
                    <p
                        class="mt-1 text-sm leading-relaxed text-muted-foreground"
                    >
                        {{ school.address }}<br />
                        {{ school.city }}
                    </p>
                </div>

                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-1">
                    <div
                        class="rounded-2xl border border-border/70 bg-card p-5 shadow-sm"
                    >
                        <span
                            class="inline-flex size-10 items-center justify-center rounded-xl bg-amber-100 text-amber-700"
                        >
                            <Phone class="size-5" />
                        </span>
                        <h2 class="mt-3 font-bold">Telepon</h2>
                        <a
                            :href="`tel:${school.phone.replace(/[^0-9+]/g, '')}`"
                            class="mt-1 block text-sm text-muted-foreground hover:text-primary"
                        >
                            {{ school.phone }}
                        </a>
                    </div>
                    <div
                        class="rounded-2xl border border-border/70 bg-card p-5 shadow-sm"
                    >
                        <span
                            class="inline-flex size-10 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700"
                        >
                            <Mail class="size-5" />
                        </span>
                        <h2 class="mt-3 font-bold">Email</h2>
                        <a
                            :href="`mailto:${school.email}`"
                            class="mt-1 block text-sm break-all text-muted-foreground hover:text-primary"
                        >
                            {{ school.email }}
                        </a>
                    </div>
                </div>

                <div
                    class="rounded-2xl border border-border/70 bg-card p-5 shadow-sm"
                >
                    <span
                        class="inline-flex size-10 items-center justify-center rounded-xl bg-slate-100 text-slate-700"
                    >
                        <Clock class="size-5" />
                    </span>
                    <h2 class="mt-3 font-bold">Jam layanan</h2>
                    <ul class="mt-1 space-y-1 text-sm text-muted-foreground">
                        <li>Senin &ndash; Jumat: 07.00 &ndash; 15.00</li>
                        <li>Sabtu: 07.00 &ndash; 12.00</li>
                        <li>Minggu &amp; hari libur: tutup</li>
                    </ul>
                </div>

                <div
                    class="rounded-2xl border border-border/70 bg-card p-5 shadow-sm"
                >
                    <h2 class="font-bold">Media sosial</h2>
                    <p class="mt-1 text-sm text-muted-foreground">
                        Ikuti kegiatan terbaru sekolah melalui kanal resmi kami.
                    </p>
                    <SocialLinks class="mt-3" :socials="school.socials" />
                </div>
            </div>

            <div class="flex flex-col gap-4">
                <div
                    class="overflow-hidden rounded-2xl border border-border/70 bg-card shadow-sm"
                >
                    <iframe
                        :src="school.maps_embed_url"
                        :title="`Peta lokasi ${school.name}`"
                        class="h-[360px] w-full sm:h-[440px]"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        allowfullscreen
                    />
                </div>
                <div
                    class="rounded-2xl border border-border/70 bg-muted/40 p-5"
                >
                    <h2 class="font-bold">
                        Ingin melihat dokumentasi kegiatan?
                    </h2>
                    <p class="mt-1 text-sm text-muted-foreground">
                        Semua foto dan video kegiatan sekolah dapat diakses
                        secara publik.
                    </p>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <Link
                            :href="gallery.index()"
                            class="rounded-full bg-primary px-4 py-2 text-sm font-semibold text-primary-foreground"
                        >
                            Buka Galeri
                        </Link>
                        <Link
                            :href="albums.index()"
                            class="rounded-full border border-border px-4 py-2 text-sm font-semibold hover:bg-background"
                        >
                            Lihat Album
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
