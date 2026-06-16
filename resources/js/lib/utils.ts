import type { InertiaLinkProps } from '@inertiajs/vue3';
import { clsx } from 'clsx';
import type { ClassValue } from 'clsx';
import { twMerge } from 'tailwind-merge';

export function cn(...inputs: ClassValue[]) {
    return twMerge(clsx(inputs));
}

export function toUrl(href: NonNullable<InertiaLinkProps['href']>) {
    return typeof href === 'string' ? href : href?.url;
}

export function excerpt(message: string, limit: number = 120) {
    return (message ?? false) && typeof message === 'string'
        ? message.trim().slice(0, limit)
        : message;
}

export function extractFromObject(object: any, keysToExtract: []) {
    const extracted = keysToExtract.reduce((acc, key) => {
        if (key in object) {
            acc[key] = object[key];
        }

        return acc;
    }, {});

    return extracted;
}
