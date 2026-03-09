
<table  class="table align-middle table-row-dashed fs-6 gy-5">
    
    <thead>
        <tr class="text-start text-gray-400 fw-bold fs-7 text-uppercase gs-0 data_tables">
            {{-- <th class="w-10px pe-2">SNO.</th> --}}
            <th class="min-w-125px">Image</th>
            {{-- <th class="min-w-125px">SKU</th> --}}
            <th class="min-w-125px">Name</th>
            <th class="min-w-125px">Price</th>
            <th class="min-w-125px">Membership Price</th>
            {{-- <th class="min-w-125px">QTY</th> --}}
            <th class="min-w-125px">Status</th>
            @canany(['products-edit', 'products-delete'])
            <th class="text-center min-w-70px">Actions</th>
            @endcanany
        </tr>
    </thead>
    <tbody>
        @foreach ($products as $key => $product)
        <tr>
            {{-- <td>{{$product->id}}</td> --}}
			
            <td>
				 @if ($product->images)
                <div class="d-flex align-items-center">
                    <div class="symbol symbol-45px me-5">
                        <img src="{{ asset('ecommerce/products/'.$product->images[0]) }}"
                            style="width: 120px; height: 90px; object-fit: cover;">
                    </div>
                </div>
				 @else
				NO Image
				 @endif
            </td>
            {{-- <td>{{ $product->sku_name }}</td> --}}
            <td>{{ $product->product_name }}</td>
            <td>${{ $product->price }}</td>
            <td>${{ $product->membership_price }}</td>
            {{-- <td>{{ $product->quantity }}</td> --}}
            <td>
                @if ($product->status == 'active')
                <div class="badge badge-light-success">Active</div>
                @else
                <div class="badge badge-light-danger">Inactive</div>
                @endif
            </td>

            @canany(['products-edit', 'products-delete'])
            <td class="text-center">
                <div class="dropdown">
                    <svg id="self_car_{{ $key }}" class="dropdown-toggle outline-none cursor-pointer"
                        width="30" height="30" viewBox="0 0 30 30" fill="none"
                        xmlns="http://www.w3.org/2000/svg" data-toggle="dropdown" aria-expanded="false"
                        aria-haspopup="true">
                        <circle cx="15" cy="15" r="14.5" fill="white" stroke="#E1E3EA" />
                        <path
                            d="M10.9993 13.6667C10.266 13.6667 9.66602 14.2667 9.66602 15C9.66602 15.7333 10.266 16.3333 10.9993 16.3333C11.7327 16.3333 12.3327 15.7333 12.3327 15C12.3327 14.2667 11.7327 13.6667 10.9993 13.6667ZM18.9993 13.6667C18.266 13.6667 17.666 14.2667 17.666 15C17.666 15.7333 18.266 16.3333 18.9993 16.3333C19.7327 16.3333 20.3327 15.7333 20.3327 15C20.3327 14.2667 19.7327 13.6667 18.9993 13.6667ZM14.9993 13.6667C14.266 13.6667 13.666 14.2667 13.666 15C13.666 15.7333 14.266 16.3333 14.9993 16.3333C15.7327 16.3333 16.3327 15.7333 16.3327 15C16.3327 14.2667 15.7327 13.6667 14.9993 13.6667Z"
                            fill="#5E6278" />
                    </svg>

                    <div class="dropdown-more-details menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4 mt-10 new-dp1 dropdown-menu"
                        id="sey_{{ $key }}" aria-labelledby="self_car_{{ $key }}">
                        <div class="menu-item px-3">
                            @can('products-edit')
                            <a href="{{ route('admin.products.edit', $product->id) }}?page={{ request('page') }}&per_page={{ request('per_page', 10) }}"
                                class="menu-link px-3">
                                <i class="fa fa-edit"></i>
                                Edit
                            </a>
                             <a href="{{ route('admin.products.show', $product->id) }}"
                                class="menu-link px-3">
                               <i class="fa fa-eye"></i>
                                View
                            </a>
                            @endcan
                            @can('products-delete')
                            <a class="menu-link px-3" onclick="confirmDelete({{ $product->id }})">
                               <i class="fa fa-trash"></i>
                                Delete
                            </a>
                            <form action="{{ route('admin.products.destroy', $product->id) }}"
                                id="delete_form_{{ $product->id }}" method="POST">
                                @method('DELETE')
                                @csrf
                            </form>
                            @endcan
                        </div>
                    </div>
                </div>
            </td>
            @endcanany
        </tr>
        @endforeach
    </tbody>
</table>
{!! $products->appends(request()->except('page'))->links() !!}
<hr>


