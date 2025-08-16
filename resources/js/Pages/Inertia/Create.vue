<script setup>
import { reactive, computed } from 'vue'
import { Inertia } from '@inertiajs/inertia'
import { usePage } from '@inertiajs/inertia-vue3'
import InputError from '@/Components/InputError.vue'

const form = reactive({
  title: null,
  content: null,
})

// Inertia のページ props から errors を参照
const errors = computed(() => usePage().props.value.errors || {})

const submitFunction = () => {
  Inertia.post('/inertia', form)
}
</script>

<template>
  <!-- ← これだけで まとめエラー を表示できる -->
  <InputError summary :errors="errors" />

  <form @submit.prevent="submitFunction">
    <!-- 件名 -->
    <input type="text" name="title" v-model="form.title" /><br />
    <InputError :message="errors && errors.title" />

    <!-- 本文 -->
    <input type="text" name="content" v-model="form.content" /><br />
    <InputError :message="errors && errors.content" />

    <button class="mt-4">送信</button>
  </form>
</template>
