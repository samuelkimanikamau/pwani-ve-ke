<div>
    {{-- Step 1: Preferences --}}
    @if($step === 1)
        <div class="max-w-3xl mx-auto">
            <div class="text-center mb-4 sm:mb-10">
                <h2 class="text-xl sm:text-3xl font-bold text-slate-900">Plan Your Perfect Trip</h2>
                <p class="mt-1 sm:mt-2 text-sm sm:text-base text-slate-600">Tell us your preferences and our AI will create a personalized itinerary</p>
            </div>

            @if(session('error'))
                <div class="mb-6 rounded-lg bg-red-50 border border-red-200 p-4 text-red-700 text-sm">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white rounded-xl sm:rounded-2xl shadow-sm border border-slate-200 p-4 sm:p-8 space-y-6 sm:space-y-8">
                {{-- Duration --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2 sm:mb-3">Trip Duration</label>
                    <div class="flex items-center gap-4">
                        <input type="range" wire:model.live="durationDays" min="1" max="14" class="flex-1 h-2 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-teal-600">
                        <span class="text-lg font-bold text-teal-700 min-w-[60px] text-center">{{ $durationDays }} {{ $durationDays === 1 ? 'day' : 'days' }}</span>
                    </div>
                </div>

                {{-- Counties --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-3">Which counties do you want to visit?</label>
                    @error('selectedCounties') <p class="text-red-500 text-xs mb-2">{{ $message }}</p> @enderror
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                        @foreach($this->availableCounties as $county)
                            <button
                                type="button"
                                wire:click="toggleCounty('{{ $county->slug }}')"
                                class="relative rounded-xl border-2 px-4 py-3 text-sm font-medium transition-all {{ in_array($county->slug, $selectedCounties) ? 'border-teal-500 bg-teal-50 text-teal-700' : 'border-slate-200 bg-white text-slate-600 hover:border-slate-300' }}"
                            >
                                {{ $county->name }}
                                @if(in_array($county->slug, $selectedCounties))
                                    <svg class="absolute top-1.5 right-1.5 w-4 h-4 text-teal-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                @endif
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- Budget Tier --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-3">Budget Level</label>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        @foreach(['budget' => ['Budget', 'Under 5K KES/night'], 'mid' => ['Mid-Range', '5-15K KES/night'], 'luxury' => ['Luxury', '15K+ KES/night']] as $tier => $info)
                            <button
                                type="button"
                                wire:click="$set('budgetTier', '{{ $tier }}')"
                                class="rounded-xl border-2 px-4 py-3 text-center transition-all {{ $budgetTier === $tier ? 'border-teal-500 bg-teal-50' : 'border-slate-200 bg-white hover:border-slate-300' }}"
                            >
                                <span class="block text-sm font-semibold {{ $budgetTier === $tier ? 'text-teal-700' : 'text-slate-700' }}">{{ $info[0] }}</span>
                                <span class="block text-xs {{ $budgetTier === $tier ? 'text-teal-600' : 'text-slate-500' }} mt-0.5">{{ $info[1] }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- Interests --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-3">What are you interested in?</label>
                    <div class="flex flex-wrap gap-2">
                        @foreach($this->availableInterests as $key => $label)
                            <button
                                type="button"
                                wire:click="toggleInterest('{{ $key }}')"
                                class="rounded-full px-4 py-2 text-sm font-medium transition-all {{ in_array($key, $interests) ? 'bg-teal-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}"
                            >
                                {{ $label }}
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- Travelers --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-3">Number of Travelers</label>
                    <div class="flex items-center gap-4">
                        <button type="button" wire:click="decrementTravelers" class="w-10 h-10 rounded-lg border border-slate-300 flex items-center justify-center text-slate-600 hover:bg-slate-50 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/></svg>
                        </button>
                        <span class="text-2xl font-bold text-slate-800 min-w-[40px] text-center">{{ $travelers }}</span>
                        <button type="button" wire:click="incrementTravelers" class="w-10 h-10 rounded-lg border border-slate-300 flex items-center justify-center text-slate-600 hover:bg-slate-50 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        </button>
                    </div>
                </div>

                {{-- Start Button --}}
                <div class="pt-4">
                    <button
                        wire:click="startPlanning"
                        wire:loading.attr="disabled"
                        class="w-full bg-teal-600 hover:bg-teal-700 text-white font-semibold py-4 px-6 rounded-xl transition-colors flex items-center justify-center gap-2 disabled:opacity-50"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.455 2.456L21.75 6l-1.036.259a3.375 3.375 0 00-2.455 2.456z"/></svg>
                        <span wire:loading.remove wire:target="startPlanning">Start Planning with AI</span>
                        <span wire:loading wire:target="startPlanning">Setting up your trip...</span>
                    </button>
                </div>
            </div>
        </div>

    {{-- Step 2: Chat --}}
    @elseif($step === 2)
        <div class="max-w-3xl mx-auto" x-data="{ scrollToBottom() { $nextTick(() => { const el = document.getElementById('chat-messages'); if(el) el.scrollTop = el.scrollHeight; }); } }" x-init="scrollToBottom()" @message-sent.window="scrollToBottom()">
            <div class="flex items-center justify-between gap-3 mb-2 sm:mb-6">
                <div class="min-w-0">
                    <h2 class="text-lg sm:text-2xl font-bold text-slate-900">Chat with AI Planner</h2>
                    <p class="hidden sm:block text-sm text-slate-500">Ask questions, refine preferences, then generate your itinerary</p>
                </div>
                <button wire:click="startOver" class="text-xs sm:text-sm text-slate-500 hover:text-slate-700 transition-colors shrink-0">
                    Start Over
                </button>
            </div>

            <div class="bg-white rounded-xl sm:rounded-2xl shadow-sm border border-slate-200 overflow-hidden flex flex-col h-[calc(100dvh-200px)] sm:h-auto">
                {{-- Messages --}}
                <div id="chat-messages" class="flex-1 overflow-y-auto overscroll-contain p-3 sm:p-6 space-y-4 min-h-0 sm:flex-none sm:h-[400px]">
                    @foreach($messages as $msg)
                        <div class="flex {{ $msg['role'] === 'user' ? 'justify-end' : 'justify-start' }}">
                            @if($msg['role'] === 'user')
                                <div class="max-w-[80%] rounded-2xl px-4 py-3 bg-teal-600 text-white">
                                    <p class="text-sm whitespace-pre-wrap">{{ $msg['content'] }}</p>
                                </div>
                            @else
                                <div class="max-w-[80%] rounded-2xl px-4 py-3 bg-slate-100 text-slate-800">
                                    <div class="text-sm prose prose-sm prose-slate max-w-none prose-p:my-1 prose-ul:my-1 prose-ol:my-1 prose-li:my-0.5 prose-headings:my-2 prose-headings:text-slate-900 prose-strong:text-slate-900 prose-a:text-teal-600">
                                        {!! \Illuminate\Support\Str::markdown($msg['content']) !!}
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endforeach

                    @if($isLoading)
                        <div class="flex justify-start">
                            <div class="bg-slate-100 rounded-2xl px-4 py-3">
                                <div class="flex items-center gap-1">
                                    <span class="w-2 h-2 bg-slate-400 rounded-full animate-bounce" style="animation-delay: 0ms"></span>
                                    <span class="w-2 h-2 bg-slate-400 rounded-full animate-bounce" style="animation-delay: 150ms"></span>
                                    <span class="w-2 h-2 bg-slate-400 rounded-full animate-bounce" style="animation-delay: 300ms"></span>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Input --}}
                <div class="border-t border-slate-200 p-3 sm:p-4 shrink-0">
                    <form wire:submit="sendMessage" class="flex gap-2 sm:gap-3">
                        <input
                            type="text"
                            wire:model="userMessage"
                            placeholder="Ask about places, stays, things to do..."
                            class="flex-1 min-w-0 rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 text-sm py-2.5"
                            @if($isLoading) disabled @endif
                            maxlength="500"
                        >
                        <button type="submit" class="bg-teal-600 hover:bg-teal-700 text-white px-3 sm:px-4 py-2.5 rounded-xl transition-colors disabled:opacity-50" @if($isLoading) disabled @endif>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/></svg>
                        </button>
                    </form>

                    <div class="mt-2 sm:mt-3 flex flex-col-reverse sm:flex-row items-center justify-between gap-2 sm:gap-3">
                        <span class="text-xs text-slate-400">{{ $messageCount }}/20 messages this hour</span>
                        <button
                            wire:click="generateItinerary"
                            wire:loading.attr="disabled"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition-colors disabled:opacity-50"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                            <span wire:loading.remove wire:target="generateItinerary">Generate Itinerary</span>
                            <span wire:loading wire:target="generateItinerary">Generating...</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

    {{-- Step 3: Itinerary --}}
    @elseif($step === 3)
        <div class="max-w-4xl mx-auto">
            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 mb-8">
                <div>
                    <h2 class="text-2xl sm:text-3xl font-bold text-slate-900">{{ $itinerary['title'] ?? 'Your Trip Itinerary' }}</h2>
                    @if(! empty($itinerary['description']))
                        <p class="mt-2 text-slate-600 text-sm sm:text-base">{{ $itinerary['description'] }}</p>
                    @endif
                </div>
                <button wire:click="startOver" class="self-start text-sm text-slate-500 hover:text-slate-700 px-3 py-2 rounded-lg border border-slate-200 hover:bg-slate-50 transition-colors shrink-0">
                    New Trip
                </button>
            </div>

            {{-- Summary Bar --}}
            <div class="bg-white rounded-xl border border-slate-200 p-3 sm:p-4 mb-8 flex flex-wrap items-center gap-3 sm:gap-6">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span class="text-sm font-medium text-slate-700">{{ count($itinerary['days'] ?? []) }} {{ count($itinerary['days'] ?? []) === 1 ? 'Day' : 'Days' }}</span>
                </div>
                @if(! empty($itinerary['estimated_total']))
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span class="text-sm font-medium text-slate-700">Est. KES {{ number_format($itinerary['estimated_total']) }}</span>
                    </div>
                @endif
                @if($shareUrl)
                    <div class="flex items-center gap-2 ml-auto" x-data="{ copied: false }">
                        <button
                            @click="navigator.clipboard.writeText('{{ $shareUrl }}'); copied = true; setTimeout(() => copied = false, 2000)"
                            class="inline-flex items-center gap-2 text-sm font-medium text-teal-600 hover:text-teal-700 px-3 py-1.5 rounded-lg border border-teal-200 hover:bg-teal-50 transition-colors"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/></svg>
                            <span x-show="!copied">Share Trip</span>
                            <span x-show="copied" x-cloak>Copied!</span>
                        </button>
                    </div>
                @endif
            </div>

            {{-- Day-by-day itinerary --}}
            @php
                $tripModel = $trip ?? null;
                $itemsByDay = $tripModel ? $tripModel->itemsByDay() : collect();
            @endphp

            @if($itemsByDay->isNotEmpty())
                <div class="space-y-8">
                    @foreach($itinerary['days'] ?? [] as $day)
                        <div>
                            <div class="flex items-center gap-3 mb-4">
                                <div class="w-10 h-10 bg-teal-600 text-white rounded-full flex items-center justify-center font-bold text-sm">
                                    {{ $day['day_number'] }}
                                </div>
                                <h3 class="text-xl font-bold text-slate-900">{{ $day['title'] ?? 'Day ' . $day['day_number'] }}</h3>
                            </div>

                            <div class="ml-3 sm:ml-5 border-l-2 border-teal-200 pl-4 sm:pl-8 space-y-4">
                                @foreach($itemsByDay->get($day['day_number'], collect()) as $item)
                                    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden hover:shadow-md transition-shadow">
                                        <div class="flex flex-col sm:flex-row">
                                            @if($item->image_url)
                                                <div class="sm:w-32 h-32 sm:h-auto shrink-0">
                                                    <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="w-full h-full object-cover">
                                                </div>
                                            @endif
                                            <div class="flex-1 p-4">
                                                <div class="flex items-start justify-between gap-2">
                                                    <div>
                                                        @if($item->time_slot)
                                                            <span class="text-xs font-medium text-teal-600 bg-teal-50 px-2 py-0.5 rounded-full">{{ $item->time_slot }}</span>
                                                        @endif
                                                        <h4 class="font-semibold text-slate-900 mt-1">
                                                            @if($item->detail_url)
                                                                <a href="{{ $item->detail_url }}" class="hover:text-teal-600 transition-colors">{{ $item->title }}</a>
                                                            @else
                                                                {{ $item->title }}
                                                            @endif
                                                        </h4>
                                                        @if($item->county_name)
                                                            <p class="text-xs text-slate-500 mt-0.5">{{ $item->county_name }}</p>
                                                        @endif
                                                    </div>
                                                    <div class="text-right shrink-0">
                                                        @if($item->estimated_cost)
                                                            <span class="text-sm font-semibold text-slate-700">KES {{ number_format($item->estimated_cost) }}</span>
                                                        @endif
                                                        <span class="block text-xs text-slate-400 capitalize">{{ $item->type }}</span>
                                                    </div>
                                                </div>
                                                @if($item->notes)
                                                    <p class="text-sm text-slate-600 mt-2">{{ $item->notes }}</p>
                                                @endif
                                                <div class="mt-3 flex gap-2">
                                                    @if($item->booking_url)
                                                        <a href="{{ $item->booking_url }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1 text-xs font-semibold bg-emerald-600 text-white px-3 py-1.5 rounded-lg hover:bg-emerald-700 transition-colors">
                                                            Book Now
                                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                                        </a>
                                                    @endif
                                                    @if($item->detail_url)
                                                        <a href="{{ $item->detail_url }}" class="inline-flex items-center gap-1 text-xs font-medium text-teal-600 hover:text-teal-700 px-3 py-1.5 rounded-lg border border-teal-200 hover:bg-teal-50 transition-colors">
                                                            View Details
                                                        </a>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                {{-- Fallback: show itinerary from raw data when items not yet saved --}}
                <div class="space-y-8">
                    @foreach($itinerary['days'] ?? [] as $day)
                        <div>
                            <div class="flex items-center gap-3 mb-4">
                                <div class="w-10 h-10 bg-teal-600 text-white rounded-full flex items-center justify-center font-bold text-sm">
                                    {{ $day['day_number'] }}
                                </div>
                                <h3 class="text-xl font-bold text-slate-900">{{ $day['title'] ?? 'Day ' . $day['day_number'] }}</h3>
                            </div>
                            <div class="ml-3 sm:ml-5 border-l-2 border-teal-200 pl-4 sm:pl-8 space-y-3">
                                @foreach($day['items'] ?? [] as $item)
                                    <div class="bg-white rounded-xl border border-slate-200 p-4">
                                        <div class="flex items-start justify-between">
                                            <div>
                                                @if(! empty($item['time_slot']))
                                                    <span class="text-xs font-medium text-teal-600 bg-teal-50 px-2 py-0.5 rounded-full">{{ $item['time_slot'] }}</span>
                                                @endif
                                                <h4 class="font-semibold text-slate-900 mt-1">{{ $item['name'] ?? 'Activity' }}</h4>
                                            </div>
                                            @if(! empty($item['estimated_cost']))
                                                <span class="text-sm font-semibold text-slate-700">KES {{ number_format($item['estimated_cost']) }}</span>
                                            @endif
                                        </div>
                                        @if(! empty($item['notes']))
                                            <p class="text-sm text-slate-600 mt-2">{{ $item['notes'] }}</p>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            {{-- Book This Trip CTA --}}
            <div class="mt-10 bg-gradient-to-r from-emerald-600 to-teal-600 rounded-2xl p-6 sm:p-8">
                <div class="flex flex-col sm:flex-row items-center gap-6">
                    <div class="flex-1 text-center sm:text-left">
                        <h3 class="text-xl font-bold text-white">Love this itinerary?</h3>
                        <p class="mt-1 text-emerald-100 text-sm">Let our travel team handle all the bookings for you. We'll arrange accommodations, transport, and activities at the best rates.</p>
                    </div>
                    <button
                        wire:click="proceedToBooking"
                        class="shrink-0 inline-flex items-center gap-2 bg-white text-emerald-700 hover:bg-emerald-50 font-bold px-8 py-3.5 rounded-xl transition-colors shadow-lg"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Book This Trip
                    </button>
                </div>
            </div>

            {{-- Back to Chat --}}
            <div class="mt-6 text-center">
                <button wire:click="$set('step', 2)" class="text-sm text-teal-600 hover:text-teal-700 font-medium">
                    Back to Chat
                </button>
            </div>
        </div>

    {{-- Step 4: Booking --}}
    @elseif($step === 4)
        <div class="max-w-2xl mx-auto">
            @if($bookingSubmitted)
                {{-- Booking Confirmation --}}
                <div class="text-center py-8">
                    <div class="w-20 h-20 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <h2 class="text-2xl sm:text-3xl font-bold text-slate-900">Booking Request Submitted!</h2>
                    <p class="mt-3 text-slate-600 max-w-md mx-auto">
                        Your booking reference is <span class="font-bold text-teal-700">{{ $bookingReference }}</span>. Our travel team will review your itinerary and contact you within 24 hours to confirm details and arrange payment.
                    </p>

                    <div class="mt-8 bg-white rounded-xl border border-slate-200 p-6 text-left max-w-sm mx-auto">
                        <h4 class="text-sm font-semibold text-slate-500 uppercase tracking-wider mb-3">What happens next</h4>
                        <div class="space-y-3">
                            <div class="flex gap-3">
                                <div class="w-6 h-6 bg-teal-100 text-teal-700 rounded-full flex items-center justify-center text-xs font-bold shrink-0">1</div>
                                <p class="text-sm text-slate-700">We review & confirm availability</p>
                            </div>
                            <div class="flex gap-3">
                                <div class="w-6 h-6 bg-teal-100 text-teal-700 rounded-full flex items-center justify-center text-xs font-bold shrink-0">2</div>
                                <p class="text-sm text-slate-700">You receive a detailed quote via email</p>
                            </div>
                            <div class="flex gap-3">
                                <div class="w-6 h-6 bg-teal-100 text-teal-700 rounded-full flex items-center justify-center text-xs font-bold shrink-0">3</div>
                                <p class="text-sm text-slate-700">Pay deposit via M-Pesa or bank transfer</p>
                            </div>
                            <div class="flex gap-3">
                                <div class="w-6 h-6 bg-teal-100 text-teal-700 rounded-full flex items-center justify-center text-xs font-bold shrink-0">4</div>
                                <p class="text-sm text-slate-700">Receive confirmed booking details</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 flex flex-wrap justify-center gap-4">
                        @if($shareUrl)
                            <a href="{{ $shareUrl }}" class="inline-flex items-center gap-2 text-sm font-medium text-teal-600 hover:text-teal-700 px-4 py-2 rounded-lg border border-teal-200 hover:bg-teal-50 transition-colors">
                                View Your Itinerary
                            </a>
                        @endif
                        <button wire:click="startOver" class="inline-flex items-center gap-2 text-sm font-medium text-slate-500 hover:text-slate-700 px-4 py-2 rounded-lg border border-slate-200 hover:bg-slate-50 transition-colors">
                            Plan Another Trip
                        </button>
                    </div>
                </div>
            @else
                {{-- Booking Form --}}
                <div class="text-center mb-6 sm:mb-8">
                    <h2 class="text-2xl sm:text-3xl font-bold text-slate-900">Book Your Trip</h2>
                    <p class="mt-2 text-sm sm:text-base text-slate-600">Fill in your details and our team will arrange everything for you</p>
                </div>

                {{-- Pricing Summary --}}
                <div class="bg-teal-50 border border-teal-200 rounded-xl p-5 mb-8">
                    <h3 class="text-sm font-semibold text-teal-800 mb-3">Pricing Summary</h3>
                    <div class="space-y-2">
                        <div class="flex justify-between text-sm">
                            <span class="text-slate-600">Estimated trip cost ({{ $travelers }} {{ $travelers === 1 ? 'traveler' : 'travelers' }})</span>
                            <span class="text-slate-800 font-medium">KES {{ number_format($itinerary['estimated_total'] ?? 0) }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-slate-600">Booking & concierge service fee</span>
                            <span class="text-slate-800 font-medium">KES {{ number_format($serviceFee ?? 0) }}</span>
                        </div>
                        <div class="border-t border-teal-300 pt-2 mt-2 flex justify-between">
                            <span class="font-semibold text-teal-800">Total</span>
                            <span class="font-bold text-teal-800 text-lg">KES {{ number_format($bookingTotal ?? 0) }}</span>
                        </div>
                    </div>
                    <p class="text-xs text-teal-600 mt-3">Final pricing confirmed after availability check. No payment required now.</p>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 sm:p-8 space-y-6">
                    {{-- Name --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Full Name *</label>
                        <input type="text" wire:model="customerName" class="w-full rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 text-sm" placeholder="John Doe">
                        @error('customerName') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Email & Phone --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Email Address *</label>
                            <input type="email" wire:model="customerEmail" class="w-full rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 text-sm" placeholder="john@example.com">
                            @error('customerEmail') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Phone Number *</label>
                            <input type="tel" wire:model="customerPhone" class="w-full rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 text-sm" placeholder="+254 7XX XXX XXX">
                            @error('customerPhone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    {{-- Dates --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Preferred Start Date *</label>
                            <input type="date" wire:model.live="preferredStartDate" min="{{ date('Y-m-d') }}" class="w-full rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 text-sm">
                            @error('preferredStartDate') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">End Date</label>
                            <input type="date" wire:model="preferredEndDate" class="w-full rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 text-sm bg-slate-50" readonly>
                            <p class="text-xs text-slate-400 mt-1">Auto-calculated from duration</p>
                        </div>
                    </div>

                    {{-- Special Requests --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Special Requests <span class="text-slate-400 font-normal">(optional)</span></label>
                        <textarea wire:model="specialRequests" rows="3" class="w-full rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 text-sm" placeholder="Dietary requirements, accessibility needs, special celebrations, preferred transport..."></textarea>
                    </div>

                    {{-- Submit --}}
                    <div class="pt-2 space-y-3">
                        <button
                            wire:click="submitBooking"
                            wire:loading.attr="disabled"
                            class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-4 px-6 rounded-xl transition-colors flex items-center justify-center gap-2 disabled:opacity-50"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span wire:loading.remove wire:target="submitBooking">Submit Booking Request</span>
                            <span wire:loading wire:target="submitBooking">Submitting...</span>
                        </button>
                        <button wire:click="$set('step', 3)" class="w-full text-sm text-slate-500 hover:text-slate-700 py-2 transition-colors">
                            Back to Itinerary
                        </button>
                    </div>

                    <p class="text-xs text-slate-400 text-center">
                        By submitting, you agree to be contacted by our travel team. No payment is taken at this stage.
                    </p>
                </div>
            @endif
        </div>
    @endif
</div>
