<script setup lang="ts">
import Button from '@/components/ui/button/Button.vue';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/Textarea';
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Head, router } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import { UserProfile } from '@/types';
import { Card } from '@/components/ui/card';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard().url,
    },
];

const props = defineProps<{
    name?: string;
    userdata: UserProfile | null;
    journals: any[];
}>();

const tahvelCookie = ref<string>();

const saveTahvelCookie = () => {
    router.put('/save-tahvel-cookie', {
        tahvel_cookie: tahvelCookie.value,
    });
};

// Computed properties for better data organization
const coursesWithGrades = computed(() => {
    if (!props.journals) return [];
    
    return props.journals.map(journal => {
        const grades = journal.journalEntries
            .filter((entry: any) => entry.grade?.code)
            .map((entry: any) => ({
                code: entry.grade.code,
                insertedBy: entry.gradeInsertedBy,
                insertedDate: new Date(entry.gradeInserted).toLocaleDateString('et-EE'),
                addInfo: entry.addInfo
            }));
            
        return {
            id: journal.id,
            name: journal.nameEt,
            teacher: journal.teachers,
            module: journal.modules?.nameEt,
            grades: grades,
            hasGrades: grades.length > 0,
            absences: journal.absences,
            totalAbsences: Object.values(journal.absences).reduce((sum: number, count: any) => sum + count, 0)
        };
    });
});

const gradeColorClass = (gradeCode: string) => {
    switch (gradeCode) {
        case 'KUTSEHINDAMINE_5':
            return 'bg-green-100 text-green-800 border-green-200';
        case 'KUTSEHINDAMINE_4':
            return 'bg-blue-100 text-blue-800 border-blue-200';
        case 'KUTSEHINDAMINE_3':
            return 'bg-yellow-100 text-yellow-800 border-yellow-200';
        case 'KUTSEHINDAMINE_2':
            return 'bg-orange-100 text-orange-800 border-orange-200';
        case 'KUTSEHINDAMINE_1':
            return 'bg-red-100 text-red-800 border-red-200';
        case 'KUTSEHINDAMINE_A':
            return 'bg-purple-100 text-purple-800 border-purple-200';
        default:
            return 'bg-gray-100 text-gray-800 border-gray-200';
    }
};

const getGradeDisplay = (gradeCode: string) => {
    switch (gradeCode) {
        case 'KUTSEHINDAMINE_5':
            return '5';
        case 'KUTSEHINDAMINE_4':
            return '4';
        case 'KUTSEHINDAMINE_3':
            return '3';
        case 'KUTSEHINDAMINE_2':
            return '2';
        case 'KUTSEHINDAMINE_1':
            return '1';
        case 'KUTSEHINDAMINE_A':
            return 'A';
        default:
            return gradeCode;
    }
};
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-6 overflow-hidden rounded-xl p-4">
            <!-- Cookie Input Section -->
            <div class="bg-white rounded-lg border p-4">
                <div class="max-w-md">
                    <Label>Tahvel auth cookie</Label>
                    <Textarea class="mt-1" v-model="tahvelCookie"></Textarea>
                    <p class="text-xs text-destructive" v-show="$page.props.errors.tahvel_cookie">
                        {{ $page.props.errors.tahvel_cookie }}
                    </p>
                </div>
                <Button @click="saveTahvelCookie" class="mt-3 w-min">Save</Button>
            </div>
            <Card class="bg-white rounded-lg border p-4" v-if="userdata?.fullname">
                <h2 class="text-xl font-semibold mb-2">Student Information</h2>
                <p class="text-gray-700">{{ userdata.fullname }}</p>
            </Card>
            <Card class="bg-white rounded-lg border overflow-hidden" v-if="coursesWithGrades.length > 0">
                <div class="px-4 py-3 border-b bg-gray-50">
                    <h2 class="text-xl font-semibold">Courses & Grades</h2>
                    <p class="text-sm text-gray-600">Academic Year 2025-26</p>
                </div>
                
                <div class="divide-y">
                    <div 
                        v-for="course in coursesWithGrades" 
                        :key="course.id"
                        class="p-4 hover:bg-gray-50 transition-colors"
                    >
                        <div class="flex justify-between items-start mb-2">
                            <div class="flex-1">
                                <h3 class="font-medium text-gray-900">{{ course.name }}</h3>
                                <p class="text-sm text-gray-600">{{ course.teacher }}</p>
                                <p class="text-xs text-gray-500 mt-1" v-if="course.module">{{ course.module }}</p>
                            </div>
                            
                            <div class="flex flex-wrap gap-2 ml-4" v-if="course.hasGrades">
                                <span 
                                    v-for="(grade, index) in course.grades" 
                                    :key="index"
                                    :class="gradeColorClass(grade.code)"
                                    class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium border"
                                    :title="`Graded by ${grade.insertedBy} on ${grade.insertedDate}${grade.addInfo ? ` - ${grade.addInfo}` : ''}`"
                                >
                                    {{ getGradeDisplay(grade.code) }}
                                    <span v-if="grade.addInfo" class="ml-1 text-xs opacity-75">
                                        ({{ grade.addInfo }})
                                    </span>
                                </span>
                            </div>
                            
                            <span v-else class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-500 border border-gray-200">
                                No grades yet
                            </span>
                        </div>
                        
                        
                        <div v-if="course.totalAbsences > 0" class="mt-2">
                            <span class="inline-flex items-center px-2 py-1 rounded text-xs bg-red-50 text-red-700 border border-red-200">
                                {{ course.totalAbsences }} absence{{ course.totalAbsences > 1 ? 's' : '' }}
                            </span>
                        </div>
                    </div>
                </div>
            </Card>

            <!-- Empty State -->
            <div v-else class="bg-white rounded-lg border p-8 text-center">
                <div class="text-gray-500">
                    <svg class="mx-auto h-12 w-12 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <h3 class="text-lg font-medium mb-2">No course data available</h3>
                    <p class="text-sm">Please ensure your Tahvel cookie is configured correctly.</p>
                </div>
            </div>

            
        </div>
    </AppLayout>
</template>