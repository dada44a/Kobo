<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

</script>

<template>
    <aside  class="hidden lg:block w-[264px] h-screen sticky top-0 shrink-0 overflow-y-auto py-6 px-4">
        <nav class="h-full" aria-label="Primary sidebar navigation">
            <div class="relative flex flex-col h-full">

                <div class="flex flex-wrap items-center gap-4 relative">
                    <div class="flex flex-wrap justify-center items-center gap-2 flex-1">

                        <div class=" font-playwright font-bold text-xl text-primary">
                            The Box
                        </div>
                    </div>

                </div>


                <div class="mt-5">
                    <div class="text-sm  mb-4">Insights</div>
                    <ul class="space-y-4 px-2 text-sm  font-medium">
                        <li>
                            <Link href="/" aria-current="page"
                                class="flex items-center gap-2.5 hover:text-blue-700 transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 rounded">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="size-[18px] fill-current overflow-visible" viewBox="0 0 512 512"
                                    aria-hidden="true">
                                    <path
                                        d="M426 495.983H86c-25.364 0-46-20.635-46-46v-242.02c0-8.836 7.163-16 16-16s16 7.164 16 16v242.02c0 7.72 6.28 14 14 14h340c7.72 0 14-6.28 14-14v-242.02c0-8.836 7.163-16 16-16s16 7.164 16 16v242.02c0 25.364-20.635 46-46 46"
                                        data-original="#000000" />
                                    <path
                                        d="M496 263.958a15.95 15.95 0 0 1-11.313-4.687L285.698 60.284c-16.375-16.376-43.02-16.376-59.396 0L27.314 259.272c-6.248 6.249-16.379 6.249-22.627 0-6.249-6.248-6.249-16.379 0-22.627L203.675 37.656c28.852-28.852 75.799-28.852 104.65 0l198.988 198.988c6.249 6.249 6.249 16.379 0 22.627A15.94 15.94 0 0 1 496 263.958M320 495.983H192c-8.837 0-16-7.164-16-16v-142c0-27.57 22.43-50 50-50h60c27.57 0 50 22.43 50 50v142c0 8.836-7.163 16-16 16m-112-32h96v-126c0-9.925-8.075-18-18-18h-60c-9.925 0-18 8.075-18 18z"
                                        data-original="#000000" />
                                </svg>
                                Dashboard
                            </Link>
                        </li>
                        <li>
                            <Link href="/workspace"
                                class="flex items-center gap-2.5 hover:text-blue-700 transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 rounded">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="size-[18px] fill-current overflow-visible" viewBox="0 0 16 16"
                                    aria-hidden="true">
                                    <path
                                        d="M13.2.2H2.8A2.603 2.603 0 0 0 .2 2.8v10.4a2.603 2.603 0 0 0 2.6 2.6h10.4a2.603 2.603 0 0 0 2.6-2.6V2.8A2.603 2.603 0 0 0 13.2.2m1.56 13a1.56 1.56 0 0 1-1.56 1.56H2.8a1.56 1.56 0 0 1-1.56-1.56v-.825l3.64-3.64 1.713 1.713a.52.52 0 0 0 .734 0L10.6 7.175V8a.52.52 0 0 0 1.04 0V5.92a.52.52 0 0 0-.52-.52H9.04a.52.52 0 0 0 0 1.04h.825L6.96 9.345 5.248 7.633a.52.52 0 0 0-.735 0L1.24 10.905V2.8A1.56 1.56 0 0 1 2.8 1.24h10.4a1.56 1.56 0 0 1 1.56 1.56Z"
                                        data-original="#000000" />
                                </svg>
                                Workspace
                            </Link>
                        </li>
                        <li>
                            <Link href="#"
                                class="flex items-center gap-2.5 hover:text-blue-700 transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 rounded">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="size-[18px] fill-current overflow-visible" viewBox="0 0 512 512"
                                    aria-hidden="true">
                                    <path
                                        d="M122.39 165.78h244.87c10.49 0 19-8.51 19-19s-8.51-19-19-19H122.39c-10.49 0-19 8.51-19 19s8.51 19 19 19m164.33 99.44c0-10.49-8.51-19-19-19H122.39c-10.49 0-19 8.51-19 19s8.51 19 19 19h145.33c10.49 0 19-8.51 19-19"
                                        data-original="#000000" />
                                    <path
                                        d="M486.63 323.71c2.04-22.33 3.41-48.35 3.44-78.68-.06-57.07-4.85-98.86-9.96-129.57-8.94-50.6-54.9-96.56-105.5-105.5C343.9 4.85 302.11.06 245.03 0c-57.07.06-98.87 4.85-129.58 9.96C64.86 18.9 18.9 64.86 9.96 115.46 4.85 146.17.07 187.96 0 245.03c.07 57.07 4.85 98.87 9.96 129.58 8.94 50.6 54.9 96.56 105.5 105.5 30.71 5.11 72.5 9.89 129.58 9.96 30.32-.03 56.34-1.4 78.66-3.44 19.84 15.87 45 25.37 72.38 25.37 64.02 0 115.93-51.9 115.93-115.92 0-27.38-9.5-52.54-25.37-72.37zM245.04 452.07c-45.02-.05-85.3-3.13-123.13-9.41-16.81-3.01-33.84-12.44-47.95-26.55s-23.53-31.13-26.55-47.95c-6.28-37.79-9.35-78.07-9.41-123.13.05-45.04 3.13-85.32 9.41-123.13 3.01-16.81 12.44-33.83 26.55-47.94s31.13-23.53 47.95-26.55C159.72 41.13 200 38.06 245.04 38c45.02.05 85.3 3.13 123.13 9.41 16.81 3.01 33.83 12.44 47.95 26.55 14.11 14.11 23.53 31.13 26.55 47.95 6.28 37.83 9.35 78.1 9.41 123.13-.02 16.9-.48 33.11-1.36 48.79-16.28-8.72-34.88-13.66-54.64-13.66-64.02 0-115.93 51.9-115.93 115.92 0 19.76 4.95 38.35 13.66 54.63-15.68.88-31.89 1.34-48.78 1.35zM396.08 474c-42.97 0-77.93-34.95-77.93-77.92s34.96-77.92 77.93-77.92 77.93 34.95 77.93 77.92S439.05 474 396.08 474"
                                        data-original="#000000" />
                                    <path
                                        d="M406.28 418.24c-2.42-.4-5.71-.78-10.2-.78s-7.78.38-10.2.78c-3.98.7-7.6 4.32-8.31 8.31-.4 2.42-.78 5.71-.78 10.2s.38 7.78.78 10.2c.7 3.98 4.32 7.6 8.31 8.31 2.42.4 5.71.78 10.2.78s7.78-.38 10.2-.78c3.98-.7 7.6-4.32 8.31-8.31.4-2.42.78-5.71.78-10.2s-.38-7.78-.78-10.2c-.7-3.98-4.32-7.6-8.31-8.31m-10.21-12.61c10.49 0 19-8.51 19-19v-31.7c0-10.49-8.51-19-19-19s-19 8.51-19 19v31.7c0 10.49 8.51 19 19 19"
                                        data-original="#000000" />
                                </svg>
                                Promote
                            </Link>
                        </li>
                    </ul>
                </div>

          

                <div class="flex-1 mt-5">
                    <div class="text-sm  mb-4">Shared</div>
                    <ul class="space-y-4 px-2 text-sm  font-medium">
                        <li>
                            <a href="#"
                                class="flex items-center gap-2.5  transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 rounded">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="size-[18px] fill-current overflow-visible" stroke="currentColor"
                                    viewBox="0 0 682.667 682.667" aria-hidden="true">
                                    <defs>
                                        <clipPath id="a" clipPathUnits="userSpaceOnUse">
                                            <path d="M0 512h512V0H0Z" data-original="#000000" />
                                        </clipPath>
                                    </defs>
                                    <g clip-path="url(#a)" transform="matrix(1.33 0 0 -1.33 0 682.667)">
                                        <path fill="none" stroke-miterlimit="10" stroke-width="40"
                                            d="M452 444H60c-22.091 0-40-17.909-40-40v-39.446l212.127-157.782c14.17-10.54 33.576-10.54 47.746 0L492 364.554V404c0 22.091-17.909 40-40 40Z"
                                            data-original="#000000" />
                                        <path
                                            d="M472 274.9V107.999c0-11.027-8.972-20-20-20H60c-11.028 0-20 8.973-20 20V274.9L0 304.652V107.999c0-33.084 26.916-60 60-60h392c33.084 0 60 26.916 60 60v196.653Z"
                                            data-original="#000000" />
                                    </g>
                                </svg>
                                Inbox
                            </a>
                        </li>
                        <li>
                            <a href="#"
                                class="flex items-center gap-2.5  transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 rounded">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="size-[18px] fill-current overflow-visible" viewBox="0 0 64 64"
                                    aria-hidden="true">
                                    <path fill-rule="evenodd"
                                        d="M14.6 6.688c-7.29 0-13.2 5.862-13.2 13.092V41.6c0 7.23 5.91 13.092 13.2 13.092h24.2a2.2 2.182 0 1 0 0-4.364H14.6A8.8 8.728 0 0 1 5.8 41.6V24.144h52.8v7.637a2.2 2.182 0 1 0 4.4 0V19.78c0-7.23-5.91-13.092-13.2-13.092zm44 13.092H5.8a8.8 8.728 0 0 1 8.8-8.728h35.2a8.8 8.728 0 0 1 8.8 8.728"
                                        clip-rule="evenodd" data-original="#000000" />
                                    <path
                                        d="M63 45.964a8.8 8.728 0 0 0-8.8-8.728H38.8a2.2 2.182 0 1 0 0 4.364h15.4a4.4 4.364 0 0 1 0 8.728h-1.84l.645-.64a2.2 2.182 0 1 0-3.11-3.085l-4.4 4.364a2.2 2.182 0 0 0 0 3.085l4.4 4.364a2.2 2.182 0 1 0 3.11-3.085l-.644-.64H54.2a8.8 8.728 0 0 0 8.8-8.727M12.4 28.508a2.2 2.182 0 1 0 0 4.364h8.8a2.2 2.182 0 1 0 0-4.364z"
                                        data-original="#000000" />
                                </svg>
                                Help
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="mt-4">
                    <ul class="space-y-4 px-2 text-sm  font-medium">
                        <li>
                            <a href="#"
                                class="flex items-center gap-2.5  transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 rounded">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="size-[18px] fill-current overflow-visible" viewBox="0 0 512 512"
                                    aria-hidden="true">
                                    <path
                                        d="M253.414 103.434c48.556 0 87.919 40.52 87.919 90.505s-39.363 90.505-87.919 90.505-87.919-40.521-87.919-90.505 39.363-90.505 87.919-90.505m0 36.202c-28.324 0-51.717 24.081-51.717 54.303s23.393 54.303 51.717 54.303 51.717-24.081 51.717-54.303-23.393-54.303-51.717-54.303"
                                        data-original="#000000" />
                                    <path
                                        d="M253.414 0c139.957 0 253.414 113.457 253.414 253.414 0 94.285-51.491 176.544-127.886 220.19-35.728 20.575-77.036 32.582-121.104 33.199l-4.423.025C113.457 506.828 0 393.371 0 253.414S113.457 0 253.414 0m-23.676 346.505c-46.331 0-87.479 29.378-102.607 73.008l-2.339 7.571c35.919 27.232 80.165 42.893 126.504 43.522l5.709-.009c38.24-.62 74.079-11.122 105.072-29.064l19.977-13.243-2.237-6.866c-14.371-44.046-55.062-74.052-101.239-74.901zm23.676-310.303c-119.963 0-217.212 97.249-217.212 217.212 0 57.493 22.337 109.77 58.807 148.624 21.668-55.072 74.965-91.735 134.73-91.735h46.831c59.905 0 113.311 36.835 134.885 92.121 36.686-38.892 59.172-91.325 59.172-149.01-.001-119.963-97.25-217.212-217.213-217.212"
                                        data-original="#000000" />
                                </svg>
                                Profile
                            </a>
                        </li>
                        <li>
                            <a href="#"
                                class="flex items-center gap-2.5  transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 rounded">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="size-[18px] fill-current overflow-visible" viewBox="0 0 32 32"
                                    aria-hidden="true">
                                    <g data-name="Layer 2">
                                        <path
                                            d="M24.915 3.663a3.15 3.15 0 0 0-2.688-1.554H9.774a3.15 3.15 0 0 0-2.688 1.554L.859 14.446a3.15 3.15 0 0 0 0 3.15l6.227 10.742a3.15 3.15 0 0 0 2.688 1.554h12.453a3.15 3.15 0 0 0 2.688-1.554l6.226-10.784a3.15 3.15 0 0 0 0-3.15zm4.41 12.841-6.227 10.784a1.05 1.05 0 0 1-.871.504H9.774a1.05 1.05 0 0 1-.872-.504L2.676 16.504a1.05 1.05 0 0 1 0-1.05L8.902 4.713a1.05 1.05 0 0 1 .872-.504h12.453a1.05 1.05 0 0 1 .871.504l6.227 10.783a1.05 1.05 0 0 1 0 1.008"
                                            data-original="#000000" />
                                        <path
                                            d="M16 9.7a6.3 6.3 0 1 0 6.3 6.3A6.3 6.3 0 0 0 16 9.7m0 10.5a4.2 4.2 0 1 1 4.2-4.2 4.2 4.2 0 0 1-4.2 4.2"
                                            data-original="#000000" />
                                    </g>
                                </svg>
                                Settings
                            </a>
                        </li>
                    </ul>


                    <a href="#"
                        class="mt-5 flex flex-wrap items-center gap-2.5 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 rounded">
                        <img src="https://readymadeui.com/team-2.webp"
                            class="w-10 h-10 rounded-md border border-slate-300" alt="user avatar" />
                        <div>
                            <p class="text-sm  font-medium">John Doe</p>
                            <p class="text-xs text-slate-600 mt-0.5">Active free account</p>
                        </div>
                    </a>
                </div>
            </div>
        </nav>
    </aside>

     <div class="lg:hidden navbar bg-base-100 shadow-sm">
        <div class="flex-1">
            <a class="btn btn-ghost text-xl font-playwright text-primary">The Box</a>
        </div>
        <div class="flex-none">
            <ul class="menu menu-horizontal px-1">
                <li>
                    <details>
                        <summary>Menu</summary>
                        <ul class="bg-base-100 rounded-t-none p-2">
                            <li><Link href="/">Dashboard</Link></li>
                            <li><Link href="/workspace">Workspace</Link></li>
                            <li><a>Promote</a></li>
                            <li><a>Inbox</a></li>
                            <li><a>Help</a></li>
                            <li><a>Profile</a></li>
                            <li><a>Settings</a></li>
                        </ul>
                    </details>
                </li>
            </ul>
        </div>
    </div>

</template>