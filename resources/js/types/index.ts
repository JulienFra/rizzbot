import type { PageProps } from '@inertiajs/core';
import type { LucideIcon } from 'lucide-vue-next';

export interface Auth {
    user: User;
}

export interface BreadcrumbItem {
    title: string;
    href: string;
}

export interface NavItem {
    title: string;
    href: string;
    icon?: LucideIcon;
    isActive?: boolean;
}

export interface TierOffer {
    slug: string;
    name: string;
    price: number;
    training: number;
    opener: number;
}

/** A training situation, as the exercise pages show it. */
export interface Exercise {
    id: number;
    title: string;
    context: string;
    difficulty: number;
    skill: string;
}

export interface SharedData extends PageProps {
    name: string;
    quote: { message: string; author: string };
    premium: boolean;
    auth: Auth;
    ziggy: {
        location: string;
        url: string;
        port: null | number;
        defaults: Record<string, unknown>;
        routes: Record<string, string>;
    };
}

export interface User {
    id: number;
    name: string;
    email: string;
    role: 'user' | 'admin';
    avatar?: string;
    email_verified_at: string | null;
    created_at: string;
    updated_at: string;
}

export type BreadcrumbItemType = BreadcrumbItem;
