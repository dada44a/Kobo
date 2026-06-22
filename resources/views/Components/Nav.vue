<template>
    <nav class="hidden lg:flex p-5 justify-around">
        <div class="flex gap-5 items-center">
            <div>
                <p class="text-3xl font-bold font-playwright">Kobo</p>
            </div>
            <div>
                <ul class="flex items-center h-full gap-4 font-md">
                    <li>Home</li>
                    <li>Novels</li>
                    <li>Profile</li>
                    <li>Events</li>
                    <li>Help</li>
                    <li>News</li>
                </ul>
            </div>
        </div>
        <div class="flex gap-4 items-center">
            <input class="input input-sm outline-none" type="text" placeholder="Search">
            <a href="">Library</a>
            <a href="" class="btn btn-sm rounded-2xl btn-primary">Publish</a>
        </div>
    </nav>
    <div class="lg:hidden navbar bg-base-100 shadow-sm">
        <div class="flex-1">
            <a class="btn btn-ghost text-xl font-playwright">Kobo</a>
        </div>
        <div class="flex-none">
            <ul class="menu menu-horizontal px-1">
                <li>
                    <details>
                        <summary>Menu</summary>
                        <ul class="bg-base-100 rounded-t-none p-2">
                            <li><a>Novels</a></li>
                            <li><a>Profile</a></li>
                            <li><a>Library</a></li>
                            <li><a>Publish</a></li>
                            <li><a>Events</a></li>
                            <li><a>Help</a></li>
                            <li><a>New</a></li>
                        </ul>
                    </details>
                </li>
            </ul>
        </div>
    </div>

</template>