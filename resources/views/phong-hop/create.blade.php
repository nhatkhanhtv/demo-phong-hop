<x-app-layout>
    <x-slot name="header">
        <h2 class='font-semibold text-xl text-gray-800 leading-tight'>Thêm phòng họp</h2>
    </x-slot>
    <div class="py-4">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg  min-h-96">
                <div class="p-6 text-gray-900">
                    <form action="{{route('phong-hop.store')}}" method="POST">
                        @csrf
                        <div class="w-1/3">
                            <label class=" font-medium text-sm text-gray-700 mb-3">Tên phòng họp</label>
                            <div class="mb-2">
                                <input type="text" name="ten_phong_hop" id="ten_phong_hop"  class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full"/>
                                @error('ten_phong_hop')
                                <span class="text-red-500">{{$message}}</span>
                                @enderror
                            </div>
                            <x-primary-button>Lưu
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

