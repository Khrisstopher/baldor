import type { Auth } from '@/types/auth';

declare module 'react' {
    interface InputHTMLAttributes<T> {
        passwordrules?: string;
    }
}

export type SidebarExercise = {
    id: number;
    position: number;
};

export type SidebarTopic = {
    id: number;
    slug: string;
    title: string;
    position: number;
    exercises: SidebarExercise[];
};

declare module '@inertiajs/core' {
    export interface InertiaConfig {
        sharedPageProps: {
            name: string;
            auth: Auth;
            sidebarOpen: boolean;
            sidebarTopics: SidebarTopic[];
            [key: string]: unknown;
        };
    }
}
