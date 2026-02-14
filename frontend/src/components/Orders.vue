<script setup>
import {onMounted, ref, watch} from 'vue'
// Deliberately simplistic & flawed (candidate should improve UX/state)
const userId = ref(1)
const page = ref(1)
const per = ref(20)
const loading = ref(false)
const data = ref([])
const count = ref(0)
const error = ref('')

async function fetchOrders() {
  loading.value = true
  error.value = ''
  try {
    const q = new URLSearchParams({
      user_id: String(userId.value),
      page: String(page.value),
      per_page: String(per.value)
    })
    const res = await fetch(`http://127.0.0.1:8080/api/orders?${q.toString()}`)
    const json = await res.json()
    data.value = json.data
    count.value = json.count
  } catch (e) {
    error.value = String(e)
  } finally {
    loading.value = false
  }
}

onMounted(fetchOrders)
watch([userId, page, per], fetchOrders)
</script>

<template>
  <section>
    <form class="mx-auto grid grid-cols-4 mb-5">
      <div class="me-5">
        <label for="user" class="block mb-2.5 text-sm font-medium text-heading">User</label>
        <input id="user" type="number" v-model="userId" min="1"
               class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body"
               placeholder="1" required/>
      </div>
      <div class="me-5">
        <label for="page" class="block mb-2.5 text-sm font-medium text-heading">Page</label>
        <input id="page" type="number" v-model="page" min="1"
               class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body"
               placeholder="1" required/>
      </div>
      <div class="me-5">
        <label for="per" class="block mb-2.5 text-sm font-medium text-heading">Per</label>
        <input id="per" type="number" v-model="per" min="1" max="100"
               class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body"
               placeholder="20" required/>
      </div>

      <div class="me-5 flex align-middle items-end justify-start">
        <button @click="fetchOrders"
                class="text-white bg-brand box-border border border-transparent hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none">
          Reload
        </button>
      </div>
    </form>
    <div v-if="loading" role="status" class="space-y-2.5 animate-pulse max-w-lg">
      <div class="flex items-center w-full">
        <div class="h-2.5 bg-neutral-quaternary rounded-full w-32"></div>
        <div class="h-2.5 ms-2 bg-neutral-quaternary rounded-full w-24"></div>
        <div class="h-2.5 ms-2 bg-neutral-quaternary rounded-full w-full"></div>
      </div>
      <div class="flex items-center w-full max-w-[480px]">
        <div class="h-2.5 bg-neutral-quaternary rounded-full w-full"></div>
        <div class="h-2.5 ms-2 bg-neutral-quaternary rounded-full w-full"></div>
        <div class="h-2.5 ms-2 bg-neutral-quaternary rounded-full w-24"></div>
      </div>
      <div class="flex items-center w-full max-w-[400px]">
        <div class="h-2.5 bg-neutral-quaternary rounded-full w-full"></div>
        <div class="h-2.5 ms-2 bg-neutral-quaternary rounded-full w-80"></div>
        <div class="h-2.5 ms-2 bg-neutral-quaternary rounded-full w-full"></div>
      </div>
      <div class="flex items-center w-full max-w-[480px]">
        <div class="h-2.5 ms-2 bg-neutral-quaternary rounded-full w-full"></div>
        <div class="h-2.5 ms-2 bg-neutral-quaternary rounded-full w-full"></div>
        <div class="h-2.5 ms-2 bg-neutral-quaternary rounded-full w-24"></div>
      </div>
      <div class="flex items-center w-full max-w-[440px]">
        <div class="h-2.5 ms-2 bg-neutral-quaternary rounded-full w-32"></div>
        <div class="h-2.5 ms-2 bg-neutral-quaternary rounded-full w-24"></div>
        <div class="h-2.5 ms-2 bg-neutral-quaternary rounded-full w-full"></div>
      </div>
      <div class="flex items-center w-full max-w-[360px]">
        <div class="h-2.5 ms-2 bg-neutral-quaternary rounded-full w-full"></div>
        <div class="h-2.5 ms-2 bg-neutral-quaternary rounded-full w-80"></div>
        <div class="h-2.5 ms-2 bg-neutral-quaternary rounded-full w-full"></div>
      </div>
      <span class="sr-only">Loading...</span>
    </div>
    <div v-else-if="error" class="p-4 mb-4 text-sm text-fg-danger-strong rounded-base bg-danger-soft" role="alert">
      <span class="font-medium">Error</span> {{ error }}
    </div>
    <div v-else>
      <div v-if="count === 0" class="p-4 text-sm text-heading rounded-base bg-neutral-secondary-medium" role="alert">
        No orders.
      </div>
      <div v-else class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default">
        <table class="w-full text-sm text-left rtl:text-right text-body">
          <thead class="text-sm text-body bg-neutral-secondary-soft border-b rounded-base border-default">
          <tr>
            <th scope="col" class="px-6 py-3 font-medium">
              ID
            </th>
            <th scope="col" class="px-6 py-3 font-medium">
              Total
            </th>
            <th scope="col" class="px-6 py-3 font-medium">
              Created At
            </th>
            <th scope="col" class="px-6 py-3 font-medium">
              Payment
            </th>
            <th scope="col" class="px-6 py-3 font-medium">
              Items
            </th>
          </tr>
          </thead>
          <tbody>
          <tr class="odd:bg-neutral-primary even:bg-neutral-secondary-soft border-b border-default" v-for="r in data"
              :key="r.id">
            <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
              {{ r.id }}
            </th>
            <td class="px-6 py-4">
              {{ r.total }}
            </td>
            <td class="px-6 py-4">
              {{ r.created_at }}
            </td>
            <td class="px-6 py-4">
              {{ r.payment?.method }} / {{ r.payment?.status }}
            </td>
            <td class="px-6 py-4">
              {{ r.items_count }}
            </td>
          </tr>
          </tbody>
        </table>
      </div>
    </div>
  </section>
</template>
