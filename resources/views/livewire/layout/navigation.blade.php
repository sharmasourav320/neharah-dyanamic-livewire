<?php

use App\Livewire\Actions\Logout;
use Livewire\Volt\Component;

new class extends Component
{
    /**
     * Log the current user out of the application.
     */
    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirect('/', navigate: true);
    }
}; ?>
<div x-data="{ open: false }" class="flex min-h-screen">

    <!-- Sidebar -->
    <aside class="w-64 bg-slate-800 text-white">

        <div class="p-4 text-xl font-bold border-b border-slate-700">
            Admin Panel
        </div>

        <nav class="mt-4">

            <a href="{{ route('dashboard') }}"
               wire:navigate
               class="block px-4 py-3 hover:bg-slate-700">
                Dashboard
            </a>

            <a href="{{ route('settings') }}"
               wire:navigate
               class="block px-4 py-3 hover:bg-slate-700">
                Settings
            </a>

            <details class="group">
        <summary class="flex justify-between items-center px-4 py-3 cursor-pointer hover:bg-slate-700">
            <span>Pages</span>
            <span>▼</span>
        </summary>

        <div class="bg-slate-800">

            <a href="{{ route('admin.pages.home') }}"
               wire:navigate
               class="block pl-8 py-2 hover:bg-slate-700">
                Home
            </a>
            <a href="{{ route('admin.companies') }}"
               wire:navigate
               class="block pl-8 py-2 hover:bg-slate-700">
                Companies  
            </a>
 
    <a href="{{ route('admin.team') }}"
       wire:navigate
       class="block pl-8 py-2 hover:bg-slate-700">

        Team Members
    </a>
   <a
        href="{{ route('admin.testimonials') }}"
        wire:navigate
        class="block pl-8 py-2 hover:bg-slate-700">

       
       
            Testimonials
        

    </a>

            <a href="{{ route('admin.pages.about') }}"
               wire:navigate
               class="block pl-8 py-2 hover:bg-slate-700">
                About Us
            </a>

           
            <a href="{{ route('admin.pricing') }}"
               wire:navigate
               class="block pl-8 py-2 hover:bg-slate-700">
                Pricing
            </a>
<!-- 
            <a href="{{ route('admin.pages.career') }}"
               wire:navigate
               class="block pl-8 py-2 hover:bg-slate-700">
                Career
            </a> -->

        </div>
    </details>

            <a href="{{ route('admin.blogs') }}"
               class="block px-4 py-3 hover:bg-slate-700">
                Blogs
            </a>

            <a
        href="{{ route('admin.services') }}"
        wire:navigate
        class="block px-4 py-3 hover:bg-slate-700">

         
            Services
      

    </a>
    <a
        href="{{ route('admin.service-faqs') }}"
        class="block px-4 py-3 hover:bg-slate-700">

         

        <span>
            Service FAQs
        </span>

    </a>
     <a href="{{ route('admin.contacts') }}"
                class="block px-4 py-3 hover:bg-slate-700">
               <span>  Contact Us</span>
            </a>

            <a href="{{ route('admin.seo') }}"
                class="block px-4 py-3 hover:bg-slate-700">
               <span> SEO</span>
            </a>

            <a href="{{ route('admin.careers') }}" class="block px-4 py-3 hover:bg-slate-700">
        <span>Careers</span>
    </a>

    <a
href="{{ route('admin.career.applications') }}"
   class="block px-4 py-3 hover:bg-slate-700">

 

<span>
Career Applications
</span>

</a>
    <a href="{{ route('admin.history') }}"  class="block px-4 py-3 hover:bg-slate-700">
      <span>
  Our History</span>

    </a>
    <a href="{{ route('admin.section-style') }}"  class="block px-4 py-3 hover:bg-slate-700">
      <span>
   Section Style</span>

    </a>

        </nav>

    </aside>

    <!-- Main Area -->
    <div class="flex-1">

        <!-- Top Navbar -->
        <nav class="bg-white border-b border-gray-200 px-6 py-4">

            <div class="flex justify-end">

                <x-dropdown align="right" width="48">

                    <x-slot name="trigger">

                        <button class="inline-flex items-center">

                            <span>
                                {{ auth()->user()->name }}
                            </span>

                            <svg class="ml-2 h-4 w-4"
                                 fill="currentColor"
                                 viewBox="0 0 20 20">
                                <path d="M5.23 7.21L10 12l4.77-4.79"/>
                            </svg>

                        </button>

                    </x-slot>

                    <x-slot name="content">

                        <x-responsive-nav-link :href="route('profile')" wire:navigate>
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <button wire:click="logout" class="w-full text-start">
                    <x-responsive-nav-link>
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </button>

 
                

                    </x-slot>

                </x-dropdown>

            </div>

        </nav>

      