<?php

use Livewire\Component;
use App\Models\User;
use App\Models\ChatMessage;

new class extends Component {
    public $users;
    public $selectedUser;
    public $newMessage;
    public $messages;

    public function selectUser($id)
    {
        $this->selectedUser = User::find($id);
        $this->loadMessages();
        //$this->selectedUser = $this->users->firstWhere('id', $id);
    }

    public function sendMessage()
    {
        // Logic to send message to the selected user
        if (!$this->selectedUser || empty($this->newMessage)) {
            return;
        }

        $message = ChatMessage::create([
            'sender_id' => auth()->id(),
            'receiver_id' => $this->selectedUser->id,
            'message' => $this->newMessage,
        ]);
        $this->messages->push($message);
        $this->newMessage = '';
    }

    public function loadMessages()
    {
        $this->messages = ChatMessage::query()
            ->where(function ($query) {
                $query->where('sender_id', auth()->id())->where('receiver_id', $this->selectedUser->id);
            })
            ->orWhere(function ($query) {
                $query->where('sender_id', $this->selectedUser->id)->where('receiver_id', auth()->id());
            })
            ->oldest()
            ->get();
    }

    public function mount()
    {
        $this->users = User::whereNot('id', auth()->id())->get();
        $this->selectedUser = $this->users->first() ?? null;
        $this->loadMessages();
    }
};
?>

<div>
    <div class="relative mb-6 w-full">
        <flux:heading size="xl" level="1">{{ __('Chat') }}</flux:heading>
        <flux:subheading size="lg" class="mb-6">{{ __('Chat Messages ') }}
        </flux:subheading>
        <flux:separator variant="subtle" />
    </div>

    <div class="flex h-[550px] text-sm border rounded-xl shadow overflow-hidden bg-white dark:bg-gray-800">
        <!-- Left: User List -->
        <div class="w-1/4 border-r bg-gray-50 dark:bg-gray-700">
            <div class="p-4 font-bold text-gray-700 border-b dark:text-gray-200 dark:border-gray-600">Users</div>
            <div class="divide-y dark:divide-gray-600">
                @foreach ($users as $user)
                    <div wire:transition wire:click="selectUser({{ $user->id }})"
                        class="p-3 cursor-pointer hover:bg-blue-100 dark:hover:bg-gray-600 transition
                        {{ $selectedUser && $selectedUser->id === $user->id ? 'bg-blue-200 dark:bg-gray-600' : '' }}">
                        <div class="text-gray-800 dark:text-gray-200">{{ $user->name }}</div>

                        <div class="text-xs text-gray-500 dark:text-gray-400">{{ $user->email }}</div>


                    </div>
                @endforeach
            </div>
        </div>

        <!-- Right: Chat Section -->
        <div class="w-3/4 flex flex-col">
            <!-- Header -->
            <div class="p-4 border-b bg-gray-50 dark:bg-gray-700 dark:border-gray-600">
                <div class="text-lg font-semibold text-gray-800 dark:text-gray-200">{{ $selectedUser->name }}</div>
                <div class="text-xs text-gray-500 dark:text-gray-400">{{ $selectedUser->email }}</div>
            </div>

            <!-- Messages -->
            <div class="flex-1 p-4 overflow-y-auto space-y-3 bg-gray-50 dark:bg-gray-900">
                @forelse ($messages as $message)
                    <div class="flex {{ $message->sender_id === auth()->id() ? 'justify-end' : 'justify-start' }}">
                        <div
                            class="max-w-xs px-4 py-2 rounded-2xl shadow {{ $message->sender_id === auth()->id() ? 'bg-blue-600 text-white dark:bg-blue-700' : 'bg-gray-300 text-gray-900 dark:bg-gray-700 dark:text-gray-100' }}">
                            {{ $message->message }}
                        </div>
                    </div>
                @empty
                    <div class="flex items-center justify-center h-full text-gray-500 dark:text-gray-400">
                        <p class="text-sm">{{ __('No messages yet. Start a conversation!') }}</p>
                    </div>
                @endforelse

            </div>

            <!-- Input -->
            <form class="p-4 border-t bg-white dark:bg-gray-800 dark:border-gray-600 flex items-center gap-2"
                wire:submit.prevent="sendMessage">
                <input wire:model="newMessage" type="text"
                    class="flex-1 border border-gray-300 dark:border-gray-600 rounded-full px-4 py-2 text-sm focus:outline-none focus:ring focus:ring-blue-300 bg-white dark:bg-gray-700 dark:text-gray-100 dark:placeholder-gray-400"
                    placeholder="Type your message..." />
                <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 dark:bg-blue-700 dark:hover:bg-blue-800 text-white text-sm px-4 py-2 rounded-full transition">
                    Send
                </button>
            </form>
        </div>
    </div>
</div>
