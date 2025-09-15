import { InertiaLinkProps } from '@inertiajs/vue3';
import { Updater } from '@tanstack/vue-table';
import { clsx, type ClassValue } from 'clsx';
import { twMerge } from 'tailwind-merge';
import { Ref } from 'vue';

export function cn(...inputs: ClassValue[]) {
    return twMerge(clsx(inputs));
}

export function urlIsActive(urlToCheck: NonNullable<InertiaLinkProps['href']>, currentUrl: string) {
    return toUrl(urlToCheck) === currentUrl;
}

export function toUrl(href: NonNullable<InertiaLinkProps['href']>) {
    return typeof href === 'string' ? href : href?.url;
}

export function valueUpdater<T>(updaterOrValue: Updater<T>, refTarget: Ref<T>) {
    if (typeof updaterOrValue === 'function') {
        refTarget.value = (updaterOrValue as (old: T) => T)(refTarget.value);
    } else {
        refTarget.value = updaterOrValue as T;
    }
}
