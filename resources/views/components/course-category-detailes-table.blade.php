

<div class="mt-6 border rounded-lg p-4 bg-white shadow-sm">
    <h2 class="text-lg font-semibold mb-3">📁 Course Category Detailes</h2>

    @if ($getRecord()?->coursecategorydetailes->count())
        <table class="table-auto w-full text-sm border">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-3 py-2">Media File</th>
                    <th class="px-3 py-2">Order</th>
                    <th class="px-3 py-2">Download</th>
                    <th class="px-3 py-2">Thumbnail</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($getRecord()->coursecategorydetailes as $detail)
                    <tr class="border-t">
                        <td class="px-3 py-2">{{ $detail->mediafile }}</td>
                        <td class="px-3 py-2">{{ $detail->sorting_order }}</td>
                        <td class="px-3 py-2">{{ $detail->allowdownload ? '✅ Yes' : '❌ No' }}</td>
                        <td class="px-3 py-2">
                          <img src="{{ asset('storage/' . $detail->cd_thumbnail) }}" class="w-16 h-10 object-cover" />

                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p class="text-gray-500">No detailes found.</p>
    @endif
</div>
