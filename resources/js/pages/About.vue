<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import {
    ArrowRight,
    BookOpen,
    HeartHandshake,
    MapPin,
    Sparkles,
    Users,
} from '@lucide/vue';
import { computed } from 'vue';
import SchoolLogo from '@/components/public/SchoolLogo.vue';
import { contact } from '@/routes';
import albums from '@/routes/albums';
import gallery from '@/routes/gallery';
import type { School } from '@/types';

defineProps<{
    stats: {
        albums: number;
        photos: number;
    };
}>();

const page = usePage();
const school = computed(() => page.props.school as School);

const missions = [
    'Menyelenggarakan pembelajaran aktif, kreatif, dan menyenangkan yang berpihak pada siswa.',
    'Mengembangkan potensi akademik, non-akademik, dan karakter melalui kegiatan yang beragam.',
    'Membangun budaya sekolah yang aman, inklusif, dan peduli lingkungan.',
    'Melibatkan orang tua dan masyarakat sebagai mitra pendidikan.',
];

const facilities = [
    {
        title: 'Ruang Kelas Modern',
        description: 'Kelas nyaman dengan proyektor dan akses internet.',
    },
    {
        title: 'Laboratorium',
        description: 'Lab sains, komputer, dan bahasa untuk praktik siswa.',
    },
    {
        title: 'Perpustakaan',
        description: 'Koleksi buku, ruang baca, dan literasi digital.',
    },
    {
        title: 'Lapangan & Aula',
        description: 'Sarana olahraga, upacara, dan kegiatan seni.',
    },
    {
        title: 'Ruang Ibadah',
        description: 'Tempat ibadah yang tenang bagi seluruh warga sekolah.',
    },
    {
        title: 'Kantin Sehat',
        description: 'Pilihan makanan higienis dan ramah kantong siswa.',
    },
];
</script>

<template>
    <Head title="Tentang Sekolah">
        <meta
            name="description"
            :content="`Profil ${school.name}: sejarah singkat, visi, misi, fasilitas, dan komitmen sekolah terhadap pendidikan yang berkualitas.`"
        />
    </Head>

    <section
        class="border-b border-border/70 bg-gradient-to-b from-primary/[0.06] to-background"
    >
        <div
            class="mx-auto grid w-full max-w-7xl gap-10 px-4 py-14 sm:px-6 lg:grid-cols-[1.4fr_1fr] lg:items-center lg:px-8 lg:py-20"
        >
            <div>
                <p
                    class="text-xs font-semibold tracking-[0.18em] text-primary uppercase"
                >
                    Tentang Kami
                </p>
                <h1
                    class="mt-3 text-3xl font-black tracking-tight text-balance sm:text-4xl lg:text-5xl"
                >
                    {{ school.name }}
                </h1>
                <p
                    class="mt-3 text-sm font-semibold tracking-wide text-amber-600 uppercase"
                >
                    {{ school.tagline }}
                </p>
                <p
                    class="mt-5 max-w-2xl text-sm leading-relaxed text-muted-foreground sm:text-base"
                >
                    {{ school.description }}
                </p>
                <div class="mt-7 flex flex-wrap gap-3">
                    <Link
                        :href="gallery.index()"
                        class="inline-flex items-center gap-2 rounded-full bg-primary px-5 py-2.5 text-sm font-semibold text-primary-foreground"
                    >
                        Lihat Galeri
                        <ArrowRight class="size-4" />
                    </Link>
                    <Link
                        :href="contact()"
                        class="inline-flex items-center gap-2 rounded-full border border-border px-5 py-2.5 text-sm font-semibold hover:border-primary hover:text-primary"
                    >
                        Hubungi Sekolah
                    </Link>
                </div>
            </div>

            <div
                class="rounded-3xl border border-border/70 bg-card p-6 shadow-sm sm:p-8"
            >
                <div class="flex items-center gap-4">
                    <SchoolLogo class="size-16" />
                    <div>
                        <p class="text-lg font-bold">
                            Sekolah kita, rumah belajar.
                        </p>
                        <p class="text-xs text-muted-foreground">
                            Sejak berdiri hingga hari ini.
                        </p>
                    </div>
                </div>
                <dl class="mt-6 grid grid-cols-2 gap-4">
                    <div class="rounded-xl bg-muted/60 p-4">
                        <dt class="text-xs text-muted-foreground">
                            Album kegiatan
                        </dt>
                        <dd class="mt-1 text-2xl font-black">
                            {{ stats.albums }}
                        </dd>
                    </div>
                    <div class="rounded-xl bg-muted/60 p-4">
                        <dt class="text-xs text-muted-foreground">
                            Foto terarsip
                        </dt>
                        <dd class="mt-1 text-2xl font-black">
                            {{ stats.photos }}
                        </dd>
                    </div>
                </dl>
                <p
                    class="mt-5 flex items-start gap-2 text-sm leading-relaxed text-muted-foreground"
                >
                    <MapPin class="mt-0.5 size-4 shrink-0 text-primary" />
                    <span>{{ school.address }}, {{ school.city }}</span>
                </p>
            </div>
        </div>
    </section>

    <section class="mx-auto w-full max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="grid gap-5 md:grid-cols-2">
            <article
                class="rounded-2xl border border-border/70 bg-card p-6 shadow-sm sm:p-8"
            >
                <span
                    class="inline-flex size-11 items-center justify-center rounded-xl bg-primary/10 text-primary"
                >
                    <Sparkles class="size-5" />
                </span>
                <h2 class="mt-4 text-xl font-bold tracking-tight">Visi</h2>
                <p
                    class="mt-2 text-sm leading-relaxed text-muted-foreground sm:text-base"
                >
                    Menjadi sekolah unggul yang melahirkan lulusan berprestasi,
                    berkarakter mulia, dan siap berkontribusi bagi masyarakat.
                </p>
            </article>
            <article
                class="rounded-2xl border border-border/70 bg-card p-6 shadow-sm sm:p-8"
            >
                <span
                    class="inline-flex size-11 items-center justify-center rounded-xl bg-amber-100 text-amber-700"
                >
                    <Users class="size-5" />
                </span>
                <h2 class="mt-4 text-xl font-bold tracking-tight">
                    Nilai yang kami pegang
                </h2>
                <p
                    class="mt-2 text-sm leading-relaxed text-muted-foreground sm:text-base"
                >
                    Integritas, gotong royong, rasa ingin tahu, dan kepedulian
                    terhadap sesama serta lingkungan menjadi dasar setiap
                    kegiatan sekolah.
                </p>
            </article>
        </div>

        <div
            class="mt-10 rounded-2xl border border-border/70 bg-card p-6 shadow-sm sm:p-8"
        >
            <h2
                class="flex items-center gap-2 text-xl font-bold tracking-tight"
            >
                <BookOpen class="size-5 text-primary" />
                Misi Sekolah
            </h2>
            <ul class="mt-4 grid gap-3 sm:grid-cols-2">
                <li
                    v-for="(mission, index) in missions"
                    :key="index"
                    class="flex gap-3 rounded-xl bg-muted/50 p-4 text-sm leading-relaxed"
                >
                    <span
                        class="flex size-6 shrink-0 items-center justify-center rounded-full bg-primary text-[11px] font-bold text-primary-foreground"
                    >
                        {{ index + 1 }}
                    </span>
                    {{ mission }}
                </li>
            </ul>
        </div>
    </section>

    <section class="bg-muted/40">
        <div class="mx-auto w-full max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <p
                    class="text-xs font-semibold tracking-[0.18em] text-primary uppercase"
                >
                    Fasilitas
                </p>
                <h2 class="mt-2 text-2xl font-bold tracking-tight sm:text-3xl">
                    Ruang tumbuh yang mendukung
                </h2>
                <p
                    class="mt-3 text-sm leading-relaxed text-muted-foreground sm:text-base"
                >
                    Fasilitas yang nyaman dan lengkap agar siswa dapat belajar,
                    berkarya, dan berolahraga dengan optimal.
                </p>
            </div>
            <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <article
                    v-for="facility in facilities"
                    :key="facility.title"
                    class="rounded-2xl border border-border/70 bg-card p-5"
                >
                    <h3 class="font-semibold">{{ facility.title }}</h3>
                    <p
                        class="mt-1.5 text-sm leading-relaxed text-muted-foreground"
                    >
                        {{ facility.description }}
                    </p>
                </article>
            </div>
        </div>
    </section>

    <section class="mx-auto w-full max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div
            class="flex flex-col items-start justify-between gap-5 rounded-3xl border border-border/70 bg-card p-7 sm:p-9 md:flex-row md:items-center"
        >
            <div class="flex items-start gap-4">
                <span
                    class="inline-flex size-12 shrink-0 items-center justify-center rounded-2xl bg-amber-100 text-amber-700"
                >
                    <HeartHandshake class="size-6" />
                </span>
                <div>
                    <h2 class="text-xl font-bold tracking-tight">
                        Ingin berkolaborasi dengan sekolah?
                    </h2>
                    <p class="mt-1 text-sm text-muted-foreground">
                        Kami terbuka untuk kunjungan, kerja sama, dan dukungan
                        kegiatan siswa.
                    </p>
                </div>
            </div>
            <Link
                :href="contact()"
                class="inline-flex shrink-0 items-center gap-2 rounded-full bg-primary px-5 py-2.5 text-sm font-semibold text-primary-foreground"
            >
                Hubungi Kami
                <ArrowRight class="size-4" />
            </Link>
        </div>
    </section>
</template>
