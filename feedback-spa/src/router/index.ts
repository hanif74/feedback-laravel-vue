import { createRouter, createWebHistory, type RouteRecordRaw } from 'vue-router'

const routes: RouteRecordRaw[] = [
  {
    path: '/',
    name: 'home',
    component: () => import('../pages/HomePage.vue') ,
  },
  {
    path: '/about',
    name: 'about',
    component: () => import('../pages/AboutPage.vue'),
  },

  // Auth
  {
    path: '/login',
    name: 'login',
    component: () => import('../pages/LoginPage.vue'),
  },
  {
    path: '/register',
    name: 'register',
    component: () => import('../pages/RegisterPage.vue'),
  },

  // Feedback
  {
    path: '/feedback',
    name: 'feedback-list',
    component: () => import('../pages/FeedbackListPage.vue'),
  },
  {
    path: '/feedback/:id',
    name: 'feedback-detail',
    props: true,
    component: () => import('../pages/FeedbackDetailPage.vue'),
  },

  {
    path: '/submit',
    name: 'submit-feedback',
    component: () => import('../pages/SubmitFeedbackPage.vue'),
    meta: { requiresAuth: true },
    beforeEnter: () => {
      const token = localStorage.getItem('token')
      if (!token) return { name: 'login', query: { redirect: '/submit' } }
      return true
    },
  },

  {
    path: '/notifications',
    name: 'notifications', component: () => import('../pages/NotificationsPage.vue'),
    meta: { requiresAuth: true }
  },

  // 404 fallback (optional)
  {
    path: '/:pathMatch(.*)*',
    name: 'not-found',
    component: () => import('../pages/NotFoundPage.vue'),
    meta: { requiresAuth: true },
  },
]

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes,
  scrollBehavior() {
    return { top: 0 }
  },
})

router.beforeEach((to, from, next) => {
  const token = localStorage.getItem('token');

  // Check if any of the matched routes require authentication.
  const requiresAuth = to.matched.some(record => record.meta.requiresAuth);

  // If the route requires auth and there's no token, redirect to login.
  if (requiresAuth && !token) {
    next({
      name: 'login',
      query: { redirect: to.fullPath }
    });
  }
  // If the user is logged in and tries to access login/register, redirect to home.
  else if (token && (to.name === 'login' || to.name === 'register')) {
    next({ name: 'home' });
  }
  // Otherwise, allow the navigation to proceed.
  else {
    next();
  }
});

export default router
