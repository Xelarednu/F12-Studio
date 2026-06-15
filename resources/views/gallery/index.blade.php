@extends("head")

@section("content")
<div class="min-h-screen bg-gray-50 py-8 px-4 sm:px-6 lg:px-8">
    @if(session()->has("success"))
    <div class="success-popup">{{ session("success") }}</div>
    @endif

    @error('error')
    <div class="error-popup">{{ $message }}</div>
    @enderror
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-10">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Галерея</h1>
            @if ($client_info != null)
            <p class="text-lg text-gray-600">Добро пожаловать, {{ $client_info->first_name }} {{ $client_info->last_name }}</p>
            @endif
        </div>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                function updateTotalPrice() {
                    let totalPriceEl = document.getElementById('total_price');
                    let totalPrice = 0;

                    document.querySelectorAll('.priceInput').forEach(input => {
                        totalPrice += parseInt(input.value);
                    });

                    totalPriceEl.textContent = `Общая сумма ${totalPrice}€`;
                }
                updateTotalPrice();
                document.querySelectorAll('.photo-checkbox').forEach(checkbox => {
                    checkbox.addEventListener('change', function() {
                        const id = this.dataset.id;
                        const parent = document.getElementById("parent" + id);
                        let price = 0;
                        let quantity = 1;
                        let size = "";

                        if (this.checked) {
                            parent.insertAdjacentHTML("beforeend", `
                                <div class='options-container${id}'>
                                    <div>
                                        <input class="size${id}" type="radio" name="size${id}" value="small" required>
                                        Маленькая (10 х 15 см)
                                    </div>
                                    <div>
                                        <input class="size${id}" type="radio" name="size${id}" value="big">
                                        Большая (15 х 21 см)
                                    </div>
                                    <label for='quantity' id='lbl${id}'>Количество</label>
                                    <input type='number' name='quantity${id}' id='quantity${id}' style='width: 30%;' class='m-2 h-8' min='1' max='2' value='1'>
                                    <p id='price${id}'>Цена ${price}€</p>
                                    <input class='priceInput' type='hidden' name='price${id}' id='priceInput${id}' value='0'>
                                </div>`);

                            let quantityInput = document.getElementById('quantity' + id);
                            let quantityLabel = document.getElementById('lbl' + id);

                            quantityInput.setAttribute('hidden', true);
                            quantityLabel.setAttribute('hidden', true);

                            quantityInput.addEventListener('change', function() {
                                quantity = quantityInput.value;
                                updatePrice();
                            });

                            document.querySelectorAll(".size" + id).forEach(input => {
                                input.addEventListener('change', function() {
                                    if (this.checked && this.value == "small") {
                                        quantityInput.removeAttribute('hidden');
                                        quantityLabel.removeAttribute('hidden');
                                        size = this.value;
                                        updatePrice();
                                    } else if (this.checked && this.value == "big") {
                                        quantityInput.removeAttribute('hidden');
                                        quantityLabel.removeAttribute('hidden');
                                        size = this.value;
                                        updatePrice();
                                    }
                                });
                            });

                            function updatePrice() {
                                if (size == "small") {
                                    let priceLabel = document.getElementById('price' + id);
                                    let priceInput = document.getElementById('priceInput' + id);
                                    if (quantity == 1) {
                                        price = 6;
                                    } else {
                                        price = 8;
                                    }
                                    priceLabel.textContent = `Цена ${price}€`;
                                    priceInput.value = price;
                                } else {
                                    let priceLabel = document.getElementById('price' + id);
                                    let priceInput = document.getElementById('priceInput' + id);
                                    if (quantity == 1) {
                                        price = 8;
                                    } else {
                                        price = 10;
                                    }
                                    priceLabel.textContent = `Цена ${price}€`;
                                    priceInput.value = price;
                                }
                                updateTotalPrice();
                            }
                        } else {
                            let radioBox = document.querySelector(".options-container" + this.dataset.id);
                            parent.removeChild(radioBox);
                            updateTotalPrice();
                        }
                    });
                });
            });
        </script>
        <div class="bg-white p-6 rounded-lg shadow-md mb-8">
            <h2 class="text-xl font-semibold text-gray-800 mb-6">Выбор фотографий:</h2>
            <form action="/gallery" method="POST" class="space-y-6">
                @csrf
                <div class="pswp-gallery grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-6" id="gallery">
                    @foreach ($photos as $photo)
                    <div class="img-wrapper flex-col" id="{{ 'parent'.$photo['id'] }}">
                        <div>
                            <a href="{{ asset('images/clientPhotos/' . $photo['file_name']) }}"
                                data-pswp-width="{{ $photo['width'] }}"
                                data-pswp-height="{{ $photo['height'] }}"
                                class="block overflow-hidden rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300">
                                <img src="{{ asset('images/clientPhotos/' . $photo['file_name']) }}"
                                    alt="{{ $photo['file_name'] }}"
                                    class="w-full h-32 object-cover object-center">
                            </a>

                            <div class="mt-2 flex justify-center">
                                <input type="checkbox" name="selected_photos[]" data-id="{{ $photo['id'] }}" value="{{ $photo['id'] }}" class="photo-checkbox h-5 w-5 text-blue-600 rounded focus:ring-blue-500">
                            </div>
                        </div>

                    </div>

                    @endforeach
                </div>
                <div class="mt-4">
                    {{ $photos->links() }}
                </div>

                <div class="flex flex-col justify-center items-center mt-24 mb-12">
                    <p id="total_price"></p>
                    <button type="submit" onclick="return confirm('Вы уверены, что хотите выбрать эти фотографии?')"
                        class="bg-blue-600 hover:bg-blue-700 text-white focus:ring-4 focus:ring-blue-300 rounded-lg text-sm px-5 py-2.5 text-center font-medium cursor-pointer transition-colors duration-200">
                        Подтвердить выбор
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="text-center">
        <form action="{{ route('client.logout') }}" method="GET">
            <button type="submit"
                class="bg-red-600 hover:bg-red-700 text-white rounded-lg text-sm px-5 py-2.5 text-center font-medium cursor-pointer transition-colors duration-200">
                Выход
            </button>
        </form>
    </div>
</div>
</div>
@endsection