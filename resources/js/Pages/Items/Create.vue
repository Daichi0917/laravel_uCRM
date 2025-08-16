<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, usePage } from '@inertiajs/inertia-vue3'  // ← アダプタを統一
import { reactive, computed } from 'vue'
import { Inertia } from '@inertiajs/inertia'
import InputError from '@/Components/InputError.vue'

// Inertia のページ props から errors を参照（inertia-vue3 は .props.value）
const errors = computed(() => usePage().props.value?.errors ?? {})

const form = reactive({
  name: null,
  memo: null,
  price: null,
})

const storeItem = () => {
  Inertia.post('/items', form)
}
</script>

<template>
  <Head title="商品登録" />

  <AuthenticatedLayout>
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">商品登録</h2>
    </template>

    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">

          <!-- まとめエラーはこれ1行でOK -->
          <InputError summary :errors="errors" />

          <section class="text-gray-600 body-font relative">
            <form @submit.prevent="storeItem">
              <div class="container px-5 py-8 mx-auto"><!-- x-5 → px-5 に修正 -->
                <div class="lg:w-1/2 md:w-2/3 mx-auto">
                  <div class="flex flex-wrap -m-2">

                    <div class="p-2 w-full">
                      <label for="name" class="leading-7 text-sm text-gray-600">商品名</label>
                      <input id="name" name="name" v-model="form.name" type="text"
                        class="w-full bg-gray-100 bg-opacity-50 rounded border border-gray-300
                               focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-200
                               text-base outline-none text-gray-700 py-1 px-3 leading-8 transition-colors" />
                      <InputError :message="errors.name" />
                    </div>

                    <div class="p-2 w-full">
                      <label for="memo" class="leading-7 text-sm text-gray-600">メモ</label>
                      <textarea id="memo" name="memo" v-model="form.memo"
                        class="w-full bg-gray-100 bg-opacity-50 rounded border border-gray-300
                               focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-200
                               h-32 text-base outline-none text-gray-700 py-1 px-3 resize-none leading-6
                               transition-colors"></textarea>
                      <InputError :message="errors.memo" />
                    </div>

                    <div class="p-2 w-full">
                      <label for="price" class="leading-7 text-sm text-gray-600">価格</label>
                      <input id="price" name="price" v-model.number="form.price" type="number"
                        class="w-full bg-gray-100 bg-opacity-50 rounded border border-gray-300
                               focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-200
                               text-base outline-none text-gray-700 py-1 px-3 leading-8 transition-colors" />
                      <InputError :message="errors.price" />
                    </div>

                    <div class="p-2 w-full">
                      <button
                        class="flex mx-auto text-white bg-blue-500 border-0 py-2 px-8
                               focus:outline-none hover:bg-blue-600 rounded text-lg">
                        商品登録
                      </button>
                    </div>

                  </div>
                </div>
              </div>
            </form>
          </section>

        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
