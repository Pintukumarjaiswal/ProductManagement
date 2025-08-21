<x-app-layout>
    <div class="p-6">
        <h1 class="text-xl font-bold mb-4">Audit Logs</h1>
        <table class="w-full border">
            <thead class="bg-gray-200">
                <tr>
                    <th class="p-2">Admin</th>
                    <th class="p-2">Date</th>
                    <th class="p-2">Action</th>
                    <th class="p-2">Model</th>
                    <th class="p-2">Before/After</th>
                </tr>
            </thead>
            <tbody>
                @foreach($logs as $log)
                    <tr class="border-t">
                        <td class="p-2">{{ $log->admin->name }}</td>
                        <td class="p-2">{{ $log->created_at }}</td>
                        <td class="p-2">{{ ucfirst($log->action) }}</td>
                        <td class="p-2">{{ $log->model_changed }}</td>
                        <td class="p-2">
                            <pre class="text-xs">{{ json_encode($log->changes, JSON_PRETTY_PRINT) }}</pre>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-4">{{ $logs->links() }}</div>
    </div>
</x-app-layout>
