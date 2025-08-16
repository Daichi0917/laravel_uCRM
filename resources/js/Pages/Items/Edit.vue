<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, usePage } from '@inertiajs/inertia-vue3'  // ← アダプタを統一
import { reactive, computed } from 'vue'
import { Inertia } from '@inertiajs/inertia'
import InputError from '@/Components/InputError.vue'
import { route } from 'ziggy-js'

const props = defineProps({
  item: Object
})

// Inertia のページ props から errors を参照（inertia-vue3 は .props.value）
const errors = computed(() => usePage().props.value?.errors ?? {})

const form = reactive({
  id: props.item.id,
  name: props.item.name,
  memo: props.item.memo,
  price: props.item.price,
  is_selling: props.item.is_selling
})

const updateItem = id => {
  Inertia.put(route('items.update', { item: id }), form)
}
</script>

<template>
  <Head title="商品編集" />

  <AuthenticatedLayout>
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">商品編集</h2>
    </template>

    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">

          <!-- まとめエラーはこれ1行でOK -->
          <InputError summary :errors="errors" />

          <section class="text-gray-600 body-font relative">
            <form @submit.prevent="updateItem(form.id)">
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
                      <label for="is_selling" class="leading-7 text-sm text-gray-600">ステータス</label>
                      <input id="is_selling" name="is_selling" v-model="form.is_selling" value="1" type="radio"/>
                      <label class="ml-2 mr-4">販売中</label>
                      <input id="is_selling" name="is_selling" v-model="form.is_selling" value="0" type="radio"/>
                      <label class="ml-2 mr-4">停止中</label>
                      <InputError :message="errors.is_selling" />
                    </div>

                    <div class="p-2 w-full">
                      <button
                        class="flex mx-auto text-white bg-blue-500 border-0 py-2 px-8
                               focus:outline-none hover:bg-blue-600 rounded text-lg">
                        更新する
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
