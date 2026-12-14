export type SchoolSocials = {
    instagram: string;
    facebook: string;
    youtube: string;
};

export type School = {
    name: string;
    short_name: string;
    tagline: string;
    description: string;
    address: string;
    city: string;
    phone: string;
    email: string;
    maps_embed_url: string;
    socials: SchoolSocials;
};

export type Category = {
    id: number;
    name: string;
    slug: string;
    description: string | null;
    albums_count?: number;
};

export type Album = {
    id: number;
    category_id: number | null;
    title: string;
    slug: string;
    description: string | null;
    event_date: string;
    cover_photo_id: number | null;
    is_featured: boolean;
    category?: Category | null;
    cover_photo?: Photo | null;
    photos_count?: number;
    created_at: string;
};

export type PhotoComment = {
    id: number;
    photo_id: number;
    name: string;
    body: string;
    created_at: string;
};

export type Photo = {
    id: number;
    album_id: number;
    title: string | null;
    caption: string | null;
    alt_text: string | null;
    width: number;
    height: number;
    file_size: number;
    is_featured: boolean;
    url: string;
    thumb_url: string;
    download_url: string;
    album?: Album;
    created_at: string;
    likes_count?: number;
    comments_count?: number;
    liked?: boolean;
    comments?: PhotoComment[];
};

export type Video = {
    id: number;
    title: string;
    youtube_url: string;
    youtube_id: string;
    description: string | null;
    published_at: string | null;
    is_featured: boolean;
    embed_url: string;
    thumbnail_url: string;
    watch_url: string;
};

export type PaginationLink = {
    url: string | null;
    label: string;
    active: boolean;
};

export type Paginator<T> = {
    data: T[];
    links: PaginationLink[];
    current_page: number;
    last_page: number;
    from: number | null;
    to: number | null;
    total: number;
    per_page: number;
};
