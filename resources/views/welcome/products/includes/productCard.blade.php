


                
                
             <div class="product-card" data-category="electrical">
                
                            <a href="{{ route('productView', $product->slug ?: Str::slug($product->name)) }}"
                               class="product-card-link">
                
                                <div class="product-image">
                                    <img src="{{ asset($product->image()) }}" alt="{{ $product->name }}">
                                    <div class="product-overlay">
                                        <span class="product-overlay-btn">
                                            <i class="fas fa-eye"></i>
                                        </span>
                                    </div>
                                </div>
                
                                <div class="product-info">
                                    <h4>{{ $product->name }}</h4>
                                    <p>{!! $product->short_description !!}</p>
                                    <p class="product-price">
                                        {{ priceFullFormat($product->offerPrice()) }}/Square feet
                                    </p>
                                </div>
                            </a>
                
                            <div class="product-actions">
                                <a href="{{ route('productView', $product->slug ?: Str::slug($product->name)) }}"
                                   title="Add to cart"
                                   class="btn btn-primary addcart btn-cart add-to-cart-btn">
                                    Add To Cart
                                </a>
                                <button class="sg copyUrl" style="z-index: 999;" data-url="{{ route('productView', $product->slug ?: Str::slug($product->name)) }}"> <i class="fa-solid fa-share-nodes"></i></button>
                            </div>
                
                        </div>