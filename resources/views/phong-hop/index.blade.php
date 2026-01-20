<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Danh sách phòng họp
        </h2>
    </x-slot>
    <div class="py-4">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg  min-h-96">
                <div class="p-6 text-gray-900">
                    <table class="table-responsive w-full">
                        
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Tên phòng</th>
                                <th>Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($dsPhongHop as $phongHop)
                            <tr>
                             
                                <td>
                                    {{$phongHop->id}}
                                </td>
                                <td>
                                    {{$phongHop->ten_phong_hop}}
                                </td>
                                <td>
                                    <a>Sửa</a>
                                    <a>Xóa</a>
                                </td>
                            </tr>
                            @empty 
                            <tr>
                                <th colspan='3'>Chưa có phòng họp nào, vui lòng <a href="{{route('phong-hop.create')}}" class="text-decoration-underline">thêm phòng họp</a></th>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>