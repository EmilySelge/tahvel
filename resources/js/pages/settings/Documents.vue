<script setup lang="ts">
import { Head } from '@inertiajs/vue3';

import HeadingSmall from '@/components/HeadingSmall.vue';
import { Media, type BreadcrumbItem } from '@/types';

import AppLayout from '@/layouts/AppLayout.vue';
import SettingsLayout from '@/layouts/settings/Layout.vue';
import { index, store } from '@/routes/file';
import { useForm } from '@inertiajs/vue3';
import FileUpload from '@/components/FileUpload.vue';

const breadcrumbItems: BreadcrumbItem[] = [
    {
        title: 'Document settings',
        href: index().url,
    },
];

const props = defineProps<{
    documents: FileMetadata[];
}>();

console.log(props.documents)

</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbItems">
        <Head title="Documents" />

        <SettingsLayout>
            <div class="space-y-6">
                <HeadingSmall title="Documents" 
                description="Update documents to your account" />
                
                <div>
                    
                    <FileUpload :initial-files="documents"></FileUpload>
                </div>
            </div>
        </SettingsLayout>
    </AppLayout>
</template>