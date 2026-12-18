<div class="space-y-6">
    @if ($canCreateMemo)
        <link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
    @endif

    @if (session()->has('success'))
        <div class="p-3 text-sm font-medium text-green-800 bg-green-100 border border-green-300 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="p-3 text-sm font-medium text-red-800 bg-red-100 border border-red-300 rounded-lg">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="p-3 text-sm text-red-800 bg-red-50 border border-red-200 rounded-lg">
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Generate & Save Memo Number Form (For User and Admin; hidden for Super Admin / Viewer) --}}
    @if ($canCreateMemo)
        <div class="p-5 bg-white border border-gray-200 rounded-xl shadow-sm space-y-4">
            <div>
                <h2 class="text-lg font-semibold text-gray-900">Generate &amp; Save Memo Number</h2>
                <p class="text-xs text-gray-500">
                    Department: <strong>{{ $department ?: '—' }}</strong>
                    &middot;
                    Format: <code>Bernas/{{ $department ?: 'DEPT' }}/A/{{ now()->format('m') }}/{{ now()->format('Y') }}/001</code>
                </p>
            </div>

            <form wire:submit.prevent="createMemo" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">From (Requester)</label>
                        <input
                            type="text"
                            wire:model="requester"
                            class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg"
                            placeholder="Requester name"
                        >
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">To (Target / Recipient)</label>
                        <input
                            type="text"
                            wire:model="target"
                            class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg"
                            placeholder="e.g. ITD / All Staff"
                            required
                        >
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Memo Title / Subject</label>
                        <input
                            type="text"
                            wire:model="title"
                            class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg"
                            placeholder="Memo subject"
                            required
                        >
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Memo Template</label>
                        <select
                            wire:model="template"
                            class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg bg-white"
                        >
                            <option value="standard">Standard Official Memo</option>
                            <option value="formal">Formal Executive</option>
                            <option value="compact">Compact Notice</option>
                        </select>
                    </div>
                </div>

                <div wire:ignore>
                    <label class="block text-xs font-medium text-gray-700 mb-1">
                        Memo Content <span class="text-gray-400 font-normal">(Body text shown on the printed A4 memo)</span>
                    </label>
                    <div id="quill-editor" class="bg-white border border-gray-300 rounded-b-lg" style="min-height: 150px;"></div>
                </div>

                <div class="flex justify-end">
                    <button
                        type="submit"
                        id="submit-memo-btn"
                        class="px-4 py-2 text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700 rounded-lg cursor-pointer"
                    >
                        Generate &amp; Submit Memo
                    </button>
                </div>
            </form>
        </div>
    @endif

    {{-- Memo Registry --}}
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
        <div class="p-4 border-b border-gray-200 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <div>
                <h2 class="text-lg font-semibold text-gray-900">
                    Memo Registry
                    @if ($isSuperAdmin)
                        <span class="ml-2 px-2 py-0.5 text-xs font-semibold text-gray-700 bg-gray-100 border border-gray-300 rounded">
                            Read Only
                        </span>
                    @endif
                </h2>
                <p class="text-xs text-gray-500">
                    Showing generated memo numbers for <strong>{{ $isSuperAdmin ? 'All Departments' : ($department ?: 'All Departments') }}</strong>.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                @if ($isSuperAdmin)
                    <select
                        wire:model.live="departmentFilter"
                        class="px-3 py-1.5 text-sm border border-gray-300 rounded-lg bg-white"
                    >
                        <option value="">All Departments</option>
                        @foreach ($departments as $deptOption)
                            <option value="{{ $deptOption }}">{{ $deptOption }}</option>
                        @endforeach
                    </select>
                @endif

                <select
                    wire:model.live="statusFilter"
                    class="px-3 py-1.5 text-sm border border-gray-300 rounded-lg bg-white"
                >
                    <option value="">All Statuses</option>
                    <option value="pending">Pending</option>
                    <option value="approved">Approved</option>
                    <option value="rejected">Rejected</option>
                </select>

                <input
                    type="text"
                    wire:model.live.debounce.300ms="search"
                    placeholder="Search memo number, target, requester..."
                    class="px-3 py-1.5 text-sm border border-gray-300 rounded-lg w-64"
                >

                @if ($search !== '' || $statusFilter !== '' || ($isSuperAdmin && $departmentFilter !== ''))
                    <button
                        type="button"
                        wire:click="$set('search', ''); $set('statusFilter', ''); $set('departmentFilter', '');"
                        class="px-3 py-1.5 text-xs font-semibold text-gray-700 bg-gray-100 hover:bg-gray-200 border border-gray-300 rounded-lg cursor-pointer"
                    >
                        Reset
                    </button>
                @endif

                {{-- Export Csv Button --}}
                <button
                    type="button"
                    wire:click="exportCsv"
                    class="px-3 py-1.5 text-sm font-semibold text-white bg-green-600 hover:bg-green-700 rounded-lg cursor-pointer"
                >
                    Export to CSV
                </button>

                @if ($canDeleteMemos)
                    <button
                        type="button"
                        wire:click="deleteSelected"
                        wire:confirm="Are you sure you want to delete the selected memo(s)?"
                        @disabled(count($selectedMemos) === 0)
                        class="px-3 py-1.5 text-sm font-semibold text-white bg-red-600 hover:bg-red-700 disabled:opacity-40 rounded-lg cursor-pointer"
                    >
                        Delete Selected ({{ count($selectedMemos) }})
                    </button>
                @endif
            </div>
        </div>

        {{-- Admin Rejection Reason Bar --}}
        @if ($canApproveOrReject && $rejectingMemoId)
            <div class="p-3 bg-amber-50 border-b border-amber-200 flex flex-col sm:flex-row sm:items-center gap-2">
                <span class="text-xs font-semibold text-amber-900">Rejection Reason:</span>
                <input
                    type="text"
                    wire:model="rejectionReason"
                    placeholder="Enter reason for rejection (optional)..."
                    class="flex-1 px-3 py-1.5 text-sm border border-amber-300 rounded-lg bg-white"
                >
                <button
                    type="button"
                    wire:click="rejectMemo({{ $rejectingMemoId }})"
                    class="px-3 py-1.5 text-xs font-semibold text-white bg-amber-700 hover:bg-amber-800 rounded-lg cursor-pointer"
                >
                    Confirm Reject
                </button>
                <button
                    type="button"
                    wire:click="$set('rejectingMemoId', null)"
                    class="px-3 py-1.5 text-xs font-medium text-gray-700 bg-white border border-gray-300 rounded-lg cursor-pointer"
                >
                    Cancel
                </button>
            </div>
        @endif

        {{-- Memos Table --}}
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-left text-xs font-semibold text-gray-600 uppercase">
                    <tr>
                        @if ($canDeleteMemos)
                            <th class="px-4 py-3 w-10">
                                <input
                                    type="checkbox"
                                    wire:model.live="selectAll"
                                    class="rounded border-gray-300"
                                >
                            </th>
                        @endif
                        <th class="px-4 py-3">Memo No.</th>
                        <th class="px-4 py-3">Target</th>
                        <th class="px-4 py-3">Requester</th>
                        <th class="px-4 py-3">Subject</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    @forelse ($memos as $memo)
                        <tr class="hover:bg-gray-50">
                            @if ($canDeleteMemos)
                                <td class="px-4 py-3">
                                    <input
                                        type="checkbox"
                                        value="{{ $memo->id }}"
                                        wire:model.live="selectedMemos"
                                        class="rounded border-gray-300"
                                    >
                                </td>
                            @endif
                            <td class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <span>{{ $memo->memo_number }}</span>
                                    <button
                                        type="button"
                                        data-copy="{{ $memo->memo_number }}"
                                        onclick="
                                            const text = this.dataset.copy;
                                            const done = () => { this.innerText = 'Copied!'; setTimeout(() => this.innerText = 'Copy', 1500); };
                                            const fallbackCopy = (val) => {
                                                const ta = document.createElement('textarea');
                                                ta.value = val;
                                                ta.style.position = 'fixed';
                                                ta.style.opacity = '0';
                                                document.body.appendChild(ta);
                                                ta.select();
                                                document.execCommand('copy');
                                                document.body.removeChild(ta);
                                                done();
                                            };
                                            if (navigator.clipboard && window.isSecureContext) {
                                                navigator.clipboard.writeText(text).then(done).catch(() => fallbackCopy(text));
                                            } else {
                                                fallbackCopy(text);
                                            }
                                        "
                                        class="px-1.5 py-0.5 text-[11px] font-medium text-gray-600 bg-gray-100 hover:bg-gray-200 border border-gray-300 rounded cursor-pointer"
                                        title="Copy memo number"
                                    >
                                        Copy
                                    </button>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-gray-700">
                                {{ $memo->target }}
                            </td>
                            <td class="px-4 py-3 text-gray-700">
                                {{ $memo->requester }}
                            </td>
                            <td class="px-4 py-3 text-gray-900">
                                <div>{{ $memo->title }}</div>
                                @if ($memo->status === 'rejected' && $memo->rejection_reason)
                                    <div class="text-xs text-red-600 mt-0.5">
                                        Reason: {{ $memo->rejection_reason }}
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                @if ($memo->status === 'approved')
                                    <span class="px-2 py-0.5 text-xs font-semibold text-green-800 bg-green-100 rounded-full">
                                        Approved
                                    </span>
                                @elseif ($memo->status === 'rejected')
                                    <span class="px-2 py-0.5 text-xs font-semibold text-red-800 bg-red-100 rounded-full">
                                        Rejected
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 text-xs font-semibold text-amber-800 bg-amber-100 rounded-full">
                                        Pending
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap space-x-1.5">
                                <button
                                    type="button"
                                    wire:click="openMemo({{ $memo->id }})"
                                    class="px-2.5 py-1 text-xs font-semibold text-blue-700 bg-blue-50 hover:bg-blue-100 border border-blue-200 rounded cursor-pointer"
                                >
                                    View
                                </button>

                                @if ($canApproveOrReject && $memo->status === 'pending')
                                    <button
                                        type="button"
                                        wire:click="approveMemo({{ $memo->id }})"
                                        wire:loading.attr="disabled"
                                        wire:target="approveMemo({{ $memo->id }})"
                                        class="px-2.5 py-1 text-xs font-semibold text-white bg-green-600 hover:bg-green-700 disabled:opacity-50 rounded cursor-pointer"
                                    >
                                        Approve
                                    </button>

                                    <button
                                        type="button"
                                        wire:click="$set('rejectingMemoId', {{ $memo->id }})"
                                        wire:loading.attr="disabled"
                                        wire:target="rejectMemo({{ $memo->id }})"
                                        class="px-2.5 py-1 text-xs font-semibold text-white bg-amber-600 hover:bg-amber-700 disabled:opacity-50 rounded cursor-pointer"
                                    >
                                        Reject
                                    </button>
                                @endif

                                @if (in_array($memo->status, ['approved', 'rejected'], true))
                                    <a
                                        href="{{ route('memos.print', $memo) }}"
                                        class="inline-block px-2.5 py-1 text-xs font-semibold text-gray-700 bg-gray-100 hover:bg-gray-200 border border-gray-300 rounded"
                                    >
                                        Print
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $canDeleteMemos ? 7 : 6 }}" class="px-4 py-8 text-center text-sm text-gray-500">
                                No memos found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($memos->hasPages())
            <div class="px-4 py-3 border-t border-gray-200 bg-gray-50">
                {{ $memos->links() }}
            </div>
        @endif
    </div>

    @if ($viewingMemo)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
            <div class="w-full max-w-2xl bg-white rounded-xl shadow-xl border border-gray-200 overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-200 flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-bold text-gray-900">{{ $viewingMemo->memo_number }}</h3>
                        <p class="text-xs text-gray-500">
                            Dept: <strong>{{ $viewingMemo->department }}</strong>
                            &middot;
                            Template: <strong>{{ ucfirst($viewingMemo->template ?? 'standard') }}</strong>
                            &middot;
                            Status: <strong>{{ strtoupper($viewingMemo->status ?? 'pending') }}</strong>
                        </p>
                    </div>
                    <button
                        type="button"
                        wire:click="closeMemo"
                        class="px-2.5 py-1 text-xs font-semibold text-gray-600 hover:bg-gray-100 rounded cursor-pointer"
                    >
                        Close
                    </button>
                </div>

                <div class="p-5 space-y-3 text-sm max-h-[70vh] overflow-y-auto">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs bg-gray-50 p-3 rounded-lg border border-gray-200">
                        <div><span class="font-semibold text-gray-600">From:</span> {{ $viewingMemo->requester }}</div>
                        <div><span class="font-semibold text-gray-600">To:</span> {{ $viewingMemo->target }}</div>
                        <div class="sm:col-span-2"><span class="font-semibold text-gray-600">Subject:</span> <strong>{{ $viewingMemo->title }}</strong></div>
                    </div>

                    <div class="pt-2 text-gray-800 leading-relaxed">
                        {!! $viewingMemo->body ?: '<p class="text-gray-400 italic">No memo content provided.</p>' !!}
                    </div>

                    @if (($viewingMemo->status ?? '') === 'rejected' && !empty($viewingMemo->rejection_reason))
                        <div class="p-3 text-xs text-red-800 bg-red-50 border border-red-200 rounded-lg">
                            <strong>Rejection Reason:</strong> {{ $viewingMemo->rejection_reason }}
                        </div>
                    @endif

                    @if ($viewingMemo->approved_by)
                        <div>
                            <span class="font-semibold text-gray-600">
                                {{ $viewingMemo->status === 'rejected' ? 'Rejected by' : 'Approved by' }}
                            </span>
                            {{ $viewingMemo->approver?->name ?? 'Admin #' . $viewingMemo->approved_by }}
                        </div>
                    @endif

                    @if ($viewingMemo->approved_at)
                        <div>
                            <span class="font-semibold text-gray-600">Decision Date:</span>
                            {{ $viewingMemo->approved_at->format('d M Y, h:i A') }}
                        </div>
                    @endif
                </div>

                <div class="px-5 py-3 bg-gray-50 border-t border-gray-200 flex justify-end gap-2">
                    @if (in_array($viewingMemo->status, ['approved', 'rejected'], true))
                        <a
                            href="{{ route('memos.print', $viewingMemo) }}"
                            class="px-3 py-1.5 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 rounded-lg"
                        >
                            Print A4
                        </a>
                    @endif
                    <button
                        type="button"
                        wire:click="closeMemo"
                        class="px-3 py-1.5 text-xs font-semibold text-gray-700 bg-white border border-gray-300 hover:bg-gray-100 rounded-lg cursor-pointer"
                    >
                        Done
                    </button>
                </div>
            </div>
        </div>
    @endif

    @if ($canCreateMemo)
        <script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
        @script
        <script>
            const initQuill = () => {
                const editorEl = document.getElementById('quill-editor');
                if (!editorEl || editorEl.dataset.initialized === 'true' || typeof Quill === 'undefined') return;

                editorEl.dataset.initialized = 'true';

                const quill = new Quill('#quill-editor', {
                    theme: 'snow',
                    placeholder: 'Write the memo details here (this appears on the printed A4 memo)...'
                });

                const syncBody = () => {
                    const html = quill.getText().trim() === '' ? '' : quill.root.innerHTML;
                    $wire.set('body', html);
                };

                quill.on('text-change', syncBody);

                const submitBtn = document.getElementById('submit-memo-btn');
                if (submitBtn) {
                    submitBtn.addEventListener('click', syncBody);
                }

                $wire.on('memo-created', () => {
                    quill.setContents([]);
                    $wire.set('body', '');
                });
            };

            initQuill();
            document.addEventListener('livewire:navigated', initQuill);
        </script>
        @endscript
    @endif
</div>