<script setup>
import { computed, unref } from 'vue'
import { usePage } from '@inertiajs/inertia-vue3' // ← プロジェクトに合わせて

const props = defineProps({
  // 個別フィールド用（従来どおり）
  message: { type: [String, Array], default: '' },
  // まとめエラーを表示するなら true
  summary: { type: Boolean, default: false },
  // 親から渡される errors（RefでもOK）。未指定なら usePage() から取得
  errors: { type: [Object, Array], default: null },
})

const page = usePage()

// errors の取得（Ref/非Ref両対応、未指定なら page.props から）
const pageErrors = computed(() => {
  const provided = unref(props.errors)
  if (provided && typeof provided === 'object') return provided
  return page?.props?.value?.errors ?? page?.props?.errors ?? {}
})

// まとめエラーの有無
const hasSummary = computed(() => props.summary && Object.keys(pageErrors.value).length > 0)

// 個別 message を正規化（配列なら先頭要素）
const normalizedMessage = computed(() => {
  const m = unref(props.message)
  return Array.isArray(m) ? (m[0] ?? '') : (m || '')
})
</script>

<template>
  <!-- まとめエラー（赤文字／下線なし／「・」で表示） -->
  <div v-if="hasSummary" class="mb-4 p-3 text-red-600">
    <div class="font-medium">問題が発生しました。</div>
    <ul class="mt-3 list-none pl-0 text-sm">
      <li v-for="(msg, key) in pageErrors" :key="key" class="!border-0">
        ・{{ Array.isArray(msg) ? msg[0] : msg }}
      </li>
    </ul>
  </div>

  <!-- 個別フィールドのエラー -->
  <div v-show="normalizedMessage" class="mt-2">
    <p class="text-sm text-red-600">{{ normalizedMessage }}</p>
  </div>
</template>
