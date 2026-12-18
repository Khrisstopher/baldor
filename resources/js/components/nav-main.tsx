import { Link, usePage } from '@inertiajs/react';
import { BookOpen, ChevronRight, LayoutGrid } from 'lucide-react';
import { t } from '@/lib/i18n';
import { dashboard } from '@/routes';
import { show as showTopic } from '@/routes/topics';
import { show as showExercise } from '@/routes/exercises';
import { useCurrentUrl } from '@/hooks/use-current-url';
import { useSidebar } from '@/components/ui/sidebar';
import {
    Collapsible,
    CollapsibleContent,
    CollapsibleTrigger,
} from '@/components/ui/collapsible';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuLabel,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import {
    SidebarGroup,
    SidebarGroupLabel,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
    SidebarMenuSub,
    SidebarMenuSubButton,
    SidebarMenuSubItem,
} from '@/components/ui/sidebar';

export function NavMain() {
    const { sidebarTopics: topics } = usePage().props;
    const { isCurrentUrl } = useCurrentUrl();
    const { state, isMobile } = useSidebar();

    const isCollapsed = state === 'collapsed' && !isMobile;

    return (
        <SidebarGroup className="px-2 py-0">
            <SidebarGroupLabel>{t('Learning')}</SidebarGroupLabel>

            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton
                        asChild
                        isActive={isCurrentUrl(dashboard())}
                        tooltip={{ children: t('Home') }}
                    >
                        <Link href={dashboard()} prefetch>
                            <LayoutGrid />
                            <span>{t('Home')}</span>
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>

                {topics.map((topic) => {
                    const topicHref = showTopic({ topic: topic.slug });

                    const topicIsActive =
                        isCurrentUrl(topicHref) ||
                        (topic.exercises ?? []).some((exercise) =>
                            isCurrentUrl(
                                showExercise({
                                    topic: topic.slug,
                                    exercise: exercise.id,
                                }),
                            ),
                        );

                    if (isCollapsed) {
                        return (
                            <SidebarMenuItem key={topic.id}>
                                <DropdownMenu>
                                    <DropdownMenuTrigger asChild>
                                        <SidebarMenuButton
                                            tooltip={topic.title}
                                            isActive={topicIsActive}
                                        >
                                            <BookOpen />
                                            <span>{topic.title}</span>
                                        </SidebarMenuButton>
                                    </DropdownMenuTrigger>

                                    <DropdownMenuContent
                                        side="right"
                                        align="start"
                                        sideOffset={8}
                                        className="w-56"
                                    >
                                        <DropdownMenuLabel asChild>
                                            <Link
                                                href={topicHref}
                                                prefetch
                                                className="block cursor-pointer hover:bg-accent hover:text-accent-foreground"
                                            >
                                                {topic.title}
                                            </Link>
                                        </DropdownMenuLabel>

                                        {(topic.exercises ?? []).map(
                                            (exercise) => {
                                                const href = showExercise({
                                                    topic: topic.slug,
                                                    exercise: exercise.id,
                                                });

                                                const isActive =
                                                    isCurrentUrl(href);

                                                return (
                                                    <DropdownMenuItem
                                                        key={exercise.id}
                                                        asChild
                                                        className={
                                                            isActive
                                                                ? 'bg-accent text-accent-foreground'
                                                                : ''
                                                        }
                                                    >
                                                        <Link
                                                            href={href}
                                                            prefetch
                                                        >
                                                            {t('Exercise')}{' '}
                                                            {exercise.position}
                                                        </Link>
                                                    </DropdownMenuItem>
                                                );
                                            },
                                        )}
                                    </DropdownMenuContent>
                                </DropdownMenu>
                            </SidebarMenuItem>
                        );
                    }

                    return (
                        <Collapsible
                            key={topic.id}
                            asChild
                            defaultOpen={(topic.exercises ?? []).some(
                                (exercise) =>
                                    isCurrentUrl(
                                        showExercise({
                                            topic: topic.slug,
                                            exercise: exercise.id,
                                        }),
                                    ),
                            )}
                            className="group/collapsible"
                        >
                            <SidebarMenuItem>
                                <div className="flex items-center">
                                    <SidebarMenuButton
                                        asChild
                                        tooltip={topic.title}
                                        isActive={topicIsActive}
                                        className="flex-1"
                                    >
                                        <Link href={topicHref} prefetch>
                                            <BookOpen />
                                            <span>{topic.title}</span>
                                        </Link>
                                    </SidebarMenuButton>

                                    <CollapsibleTrigger asChild>
                                        <button
                                            type="button"
                                            className="flex size-8 shrink-0 items-center justify-center rounded-md hover:bg-sidebar-accent hover:text-sidebar-accent-foreground"
                                            aria-label={`${t('Exercises')}: ${topic.title}`}
                                        >
                                            <ChevronRight className="size-4 transition-transform duration-200 group-data-[state=open]/collapsible:rotate-90" />
                                        </button>
                                    </CollapsibleTrigger>
                                </div>

                                <CollapsibleContent>
                                    <SidebarMenuSub>
                                        {(topic.exercises ?? []).map(
                                            (exercise) => {
                                                const href = showExercise({
                                                    topic: topic.slug,
                                                    exercise: exercise.id,
                                                });

                                                return (
                                                    <SidebarMenuSubItem
                                                        key={exercise.id}
                                                    >
                                                        <SidebarMenuSubButton
                                                            asChild
                                                            isActive={isCurrentUrl(
                                                                href,
                                                            )}
                                                        >
                                                            <Link
                                                                href={href}
                                                                prefetch
                                                            >
                                                                <span>
                                                                    {t(
                                                                        'Exercise',
                                                                    )}{' '}
                                                                    {
                                                                        exercise.position
                                                                    }
                                                                </span>
                                                            </Link>
                                                        </SidebarMenuSubButton>
                                                    </SidebarMenuSubItem>
                                                );
                                            },
                                        )}
                                    </SidebarMenuSub>
                                </CollapsibleContent>
                            </SidebarMenuItem>
                        </Collapsible>
                    );
                })}
            </SidebarMenu>
        </SidebarGroup>
    );
}
