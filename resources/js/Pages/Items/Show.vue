<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link } from '@inertiajs/inertia-vue3'
import { route } from 'ziggy-js'
import { Inertia } from '@inertiajs/inertia';

defineProps({
  item: Object,
})

const deleteItem = id => {
  Inertia.delete(route('items.destroy',{ item: id }), {
        onBefore: () => confirm('本当に削除しますか？')
  })
}

// route() が未定義だった場合や "items.edit" が未登録だった場合に備えたフォールバック関数
const editHref = (item) => {
  try {
    // ZiggyVue プラグインが有効ならテンプレでも route() が使える
    // ルート名・パラメータはあなたの定義に合わせて（resourceなら { item: item.id } でOK）
    if (typeof route === 'function') {
      return route('items.edit', { item: item.id })
    }
  } catch (e) {
    // ここで Ziggy の「未定義」エラーなどを握りつぶしてフォールバック
  }
  // 直接パス（標準的な resource ルーティングの例）
  return `/items/${item.id}/edit`
}
</script>

<template>
  <Head title="商品詳細" />

  <AuthenticatedLayout>
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">商品詳細</h2>
    </template>

    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
          <section class="text-gray-600 body-font relative">
            <div class="container px-5 py-8 mx-auto">
              <div class="lg:w-1/2 md:w-2/3 mx-auto">
                <div class="flex flex-wrap -m-2">

                  <div class="p-2 w-full">
                    <label for="name" class="leading-7 text-sm text-gray-600">商品名</label>
                    <div
                      id="name"
                      class="w-full bg-opacity-50 rounded border border-gray-300
                             focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-200
                             text-base outline-none text-gray-700 py-1 px-3 leading-8 transition-colors"
                    >
                      {{ item.name }}
                    </div>
                  </div>

                  <div class="p-2 w-full">
                    <label for="memo" class="leading-7 text-sm text-gray-600">メモ</label>
                    <div
                      id="memo"
                      class="w-full bg-opacity-50 rounded border border-gray-300
                             focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-200
                             h-32 text-base outline-none text-gray-700 py-1 px-3 resize-none leading-6
                             transition-colors whitespace-pre-wrap"
                    >
                      {{ item.memo }}
                    </div>
                  </div>

                  <div class="p-2 w-full">
                    <label for="price" class="leading-7 text-sm text-gray-600">価格</label>
                    <div
                      id="price"
                      class="w-full bg-opacity-50 rounded border border-gray-300
                             focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-200
                             text-base outline-none text-gray-700 py-1 px-3 leading-8 transition-colors"
                    >
                      {{ item.price }}
                    </div>
                  </div>

                  <div class="p-2 w-full">
                    <label for="status" class="leading-7 text-sm text-gray-600">ステータス</label>
                    <div
                      id="status"
                      class="w-full bg-opacity-50 rounded border border-gray-300
                             focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-200
                             text-base outline-none text-gray-700 py-1 px-3 leading-8 transition-colors"
                    >
                      <span v-if="item.is_selling === 1">販売中</span>
                      <span v-else>停止中</span>
                    </div>
                  </div>

                  <div class="p-2 w-full">
                    <Link
                      as="button"
                      :href="editHref(item)"
                      class="flex mx-auto text-white bg-blue-500 border-0 py-2 px-8
                             focus:outline-none hover:bg-blue-600 rounded text-lg"
                    >
                      編集する
                    </Link>
                  </div>

                  <div class="mt-5 p-2 w-full">
                    <button @click="deleteItem(item.id)"
                      class="flex mx-auto text-white bg-red-500 border-0 py-2 px-8
                             focus:outline-none hover:bg-red-600 rounded text-lg"
                    >
                      削除する
                    </button>
                  </div>

                </div>
              </div>
            </div>
          </section>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
