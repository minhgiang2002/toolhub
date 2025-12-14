import { createRouter, createWebHistory } from 'vue-router'
import { defineAsyncComponent } from 'vue'

const pages = import.meta.glob('../components/*.vue')

function fileToPath(file) {
  return file
    .replace('.vue', '')
    .replace(/([a-z0-9])([A-Z])/g, '$1-$2')
    .toLowerCase()
}

const routes = []

Object.keys(pages).forEach(path => {
  const fileName = path.split('/').pop()
  const routePath = fileName === 'Home.vue'
    ? '/'
    : '/' + fileToPath(fileName)

  routes.push({
    path: routePath,
    name: fileName.replace('.vue', ''),
    component: defineAsyncComponent(pages[path])
  })
})

// fallback
routes.push({
  path: '/:pathMatch(.*)*',
  redirect: '/'
})

export default createRouter({
  history: createWebHistory(),
  routes
})
