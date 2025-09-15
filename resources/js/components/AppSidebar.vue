<script setup lang="ts">
import NavFooter from '@/components/NavFooter.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import { Sidebar, SidebarContent, SidebarFooter, SidebarHeader, SidebarMenu, SidebarMenuButton, SidebarMenuItem } from '@/components/ui/sidebar';
import { dashboard, dislocation, dislocation_imports_create, users, users_audit } from '@/routes';
import { type NavItem } from '@/types';
import { Link, usePage } from '@inertiajs/vue3';
import { FileDown, House, Table2, UserCog, Users } from 'lucide-vue-next';
import { computed } from 'vue';
import AppLogo from './AppLogo.vue';
const page = usePage();
const userRole = computed(() => page.props.auth.user?.role ?? 'user');

const mainNavItems: NavItem[] = [
    {
        title: 'Панель Управления',
        href: dashboard(),
        icon: House,
    },
    {
        title: 'Дислокация',
        href: dislocation(),
        icon: Table2,
    },
    {
        title: 'Загрузка Файла',
        href: dislocation_imports_create(),
        icon: FileDown,
    },
];

const footerNavItems: NavItem[] = [
    {
        title: 'Пользователи',
        href: users(),
        icon: Users,
    },
    {
        title: 'История изменений',
        href: users_audit(),
        icon: UserCog,
    },
];
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="dashboard()">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain :items="mainNavItems" />
        </SidebarContent>

        <SidebarFooter>
            <NavFooter v-if="userRole === 'admin'" :items="footerNavItems" />
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
