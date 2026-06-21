/**
 * Velora ERP Enterprise AngularJS Frontend Application
 */
const app = angular.module('veloraApp', []);

// CSRF Header configuration
app.config(['$httpProvider', function($httpProvider) {
    $httpProvider.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
    $httpProvider.defaults.xsrfCookieName = 'XSRF-TOKEN';
    $httpProvider.defaults.xsrfHeaderName = 'X-XSRF-TOKEN';
}]);

/**
 * Main Controller - Shared across the whole Customer frontend
 */
app.controller('MainController', ['$scope', '$http', '$window', function($scope, $http, $window) {
    $scope.isLoading = false;
    $scope.cartCount = 0;
    
    // Toast Alert system
    $scope.toastMessage = '';
    $scope.toastType = 'success';
    const toastEl = document.getElementById('veloraToast');
    let bootstrapToast = null;
    
    $scope.showAlert = function(message, type = 'success') {
        $scope.toastMessage = message;
        $scope.toastType = type;
        if (!bootstrapToast && toastEl) {
            bootstrapToast = new bootstrap.Toast(toastEl);
        }
        if (bootstrapToast) {
            // Apply colors
            toastEl.className = 'toast align-items-center text-white border-0 bg-' + (type === 'error' || type === 'danger' ? 'danger' : (type === 'success' ? 'success' : 'info'));
            bootstrapToast.show();
        }
    };

    // Load cart count on startup
    $scope.updateCartCount = function() {
        $http.get('/api/cart')
            .then(function(response) {
                const items = response.data.items || [];
                $scope.cartCount = items.reduce((acc, item) => acc + parseInt(item.quantity), 0);
            })
            .catch(function() {
                // Fallback to local storage for guests
                const localCart = JSON.parse(localStorage.getItem('velora_cart') || '[]');
                $scope.cartCount = localCart.reduce((acc, item) => acc + parseInt(item.quantity), 0);
            });
    };

    $scope.logout = function() {
        $scope.isLoading = true;
        $http.post('/api/auth/logout')
            .then(function() {
                $scope.showAlert('Logged out successfully', 'success');
                $window.location.href = '/';
            })
            .catch(function(err) {
                $scope.showAlert(err.data.message || 'Logout failed', 'danger');
            })
            .finally(function() {
                $scope.isLoading = false;
            });
    };

    // Initialize
    $scope.updateCartCount();
}]);

/**
 * Home Controller
 */
app.controller('HomeController', ['$scope', '$http', function($scope, $http) {
    $scope.featured = [];
    $scope.newArrivals = [];
    $scope.trending = [];
    
    $scope.addToWishlist = function(productId) {
        $http.post('/api/wishlist/toggle', { product_id: productId })
            .then(function(res) {
                $scope.showAlert(res.data.message, 'success');
            })
            .catch(function(err) {
                if (err.status === 401) {
                    $scope.showAlert('Please login to save items to your wishlist.', 'danger');
                } else {
                    $scope.showAlert('Failed to update wishlist.', 'danger');
                }
            });
    };
}]);

/**
 * Shop / Catalog Controller
 */
app.controller('ShopController', ['$scope', '$http', '$location', function($scope, $http, $location) {
    $scope.products = [];
    $scope.pagination = {};
    
    // Filters model
    $scope.filters = {
        category_id: '',
        search: '',
        min_price: '',
        max_price: '',
        sizes: [],
        sort: 'latest'
    };

    $scope.sizesList = ['XS', 'S', 'M', 'L', 'XL', 'XXL', '3XL'];

    $scope.toggleSize = function(size) {
        const idx = $scope.filters.sizes.indexOf(size);
        if (idx > -1) {
            $scope.filters.sizes.splice(idx, 1);
        } else {
            $scope.filters.sizes.push(size);
        }
        $scope.fetchProducts();
    };

    $scope.fetchProducts = function(page = 1) {
        $scope.$parent.isLoading = true;
        
        // Prepare query parameters
        const params = angular.copy($scope.filters);
        params.page = page;
        
        $http.get('/api/products', { params: params })
            .then(function(res) {
                $scope.products = res.data.data;
                $scope.pagination = {
                    current_page: res.data.current_page,
                    last_page: res.data.last_page,
                    total: res.data.total,
                    links: res.data.links
                };
            })
            .catch(function() {
                $scope.showAlert('Failed to load products', 'danger');
            })
            .finally(function() {
                $scope.$parent.isLoading = false;
            });
    };

    $scope.selectCategory = function(catId) {
        $scope.filters.category_id = catId;
        $scope.fetchProducts();
    };

    $scope.resetFilters = function() {
        $scope.filters = { category_id: '', search: '', min_price: '', max_price: '', sizes: [], sort: 'latest' };
        $scope.fetchProducts();
    };

    // Load initial products (first page)
    $scope.fetchProducts();
}]);

/**
 * Product Detail Controller
 */
app.controller('ProductDetailController', ['$scope', '$http', function($scope, $http) {
    $scope.quantity = 1;
    $scope.selectedSize = '';
    $scope.selectedColor = '';
    
    // Review form
    $scope.reviewData = { rating: 5, title: '', body: '' };

    $scope.addToCart = function(productId) {
        if (!$scope.selectedSize) {
            $scope.showAlert('Please select a size first.', 'danger');
            return;
        }

        $scope.$parent.isLoading = true;
        
        $http.post('/api/cart/add', {
            product_id: productId,
            quantity: $scope.quantity,
            size: $scope.selectedSize,
            color: $scope.selectedColor
        })
        .then(function(res) {
            $scope.showAlert(res.data.message || 'Added to cart successfully.', 'success');
            $scope.$parent.updateCartCount();
        })
        .catch(function() {
            // Local Storage fallback for guest user
            let cart = JSON.parse(localStorage.getItem('velora_cart') || '[]');
            const existingIdx = cart.findIndex(item => item.product_id === productId && item.size === $scope.selectedSize);
            
            if (existingIdx > -1) {
                cart[existingIdx].quantity += $scope.quantity;
            } else {
                cart.push({
                    product_id: productId,
                    quantity: $scope.quantity,
                    size: $scope.selectedSize,
                    color: $scope.selectedColor
                });
            }
            localStorage.setItem('velora_cart', JSON.stringify(cart));
            $scope.showAlert('Added to cart.', 'success');
            $scope.$parent.updateCartCount();
        })
        .finally(function() {
            $scope.$parent.isLoading = false;
        });
    };

    $scope.submitReview = function(productId) {
        $scope.$parent.isLoading = true;
        $http.post(`/api/products/${productId}/reviews`, $scope.reviewData)
            .then(function(res) {
                $scope.showAlert('Review submitted successfully. It will display after admin approval.', 'success');
                $scope.reviewData = { rating: 5, title: '', body: '' };
            })
            .catch(function(err) {
                $scope.showAlert(err.data.message || 'Failed to submit review.', 'danger');
            })
            .finally(function() {
                $scope.$parent.isLoading = false;
            });
    };
}]);

/**
 * Cart Controller
 */
app.controller('CartController', ['$scope', '$http', function($scope, $http) {
    $scope.cart = { items: [], subtotal: 0, discount_amount: 0, shipping_charge: 0, total: 0 };
    $scope.couponCode = '';
    $scope.couponApplied = false;
    $scope.couponDiscount = 0;
    
    $scope.fetchCart = function() {
        $scope.$parent.isLoading = true;
        $http.get('/api/cart')
            .then(function(res) {
                $scope.cart = res.data;
            })
            .catch(function() {
                // Fetch from LocalStorage for guest users
                const localCart = JSON.parse(localStorage.getItem('velora_cart') || '[]');
                if (localCart.length > 0) {
                    // Populate from DB details via API sync
                    $http.post('/api/cart/sync', { items: localCart })
                        .then(function(syncRes) {
                            $scope.cart = syncRes.data;
                        });
                }
            })
            .finally(function() {
                $scope.$parent.isLoading = false;
            });
    };

    $scope.updateQty = function(itemId, change) {
        const item = $scope.cart.items.find(i => i.id === itemId);
        if (!item) return;

        const newQty = parseInt(item.quantity) + change;
        if (newQty <= 0) {
            $scope.removeItem(itemId);
            return;
        }

        $scope.$parent.isLoading = true;
        $http.put(`/api/cart/items/${itemId}`, { quantity: newQty })
            .then(function(res) {
                $scope.cart = res.data;
                $scope.$parent.updateCartCount();
            })
            .catch(function() {
                // Update local storage
                let cart = JSON.parse(localStorage.getItem('velora_cart') || '[]');
                const idx = cart.findIndex(i => i.product_id === item.product_id && i.size === item.size);
                if (idx > -1) {
                    cart[idx].quantity = newQty;
                    localStorage.setItem('velora_cart', JSON.stringify(cart));
                }
                $scope.fetchCart();
            })
            .finally(function() {
                $scope.$parent.isLoading = false;
            });
    };

    $scope.removeItem = function(itemId) {
        $scope.$parent.isLoading = true;
        $http.delete(`/api/cart/items/${itemId}`)
            .then(function(res) {
                $scope.cart = res.data;
                $scope.showAlert('Item removed from cart.', 'success');
                $scope.$parent.updateCartCount();
            })
            .catch(function() {
                // Guest storage delete
                let cart = JSON.parse(localStorage.getItem('velora_cart') || '[]');
                // Find index to delete
                const item = $scope.cart.items.find(i => i.id === itemId);
                if (item) {
                    cart = cart.filter(i => !(i.product_id === item.product_id && i.size === item.size));
                    localStorage.setItem('velora_cart', JSON.stringify(cart));
                }
                $scope.showAlert('Item removed.', 'success');
                $scope.fetchCart();
            })
            .finally(function() {
                $scope.$parent.isLoading = false;
            });
    };

    $scope.applyCoupon = function() {
        if (!$scope.couponCode) return;
        
        $scope.$parent.isLoading = true;
        $http.post('/api/coupon/validate', { code: $scope.couponCode })
            .then(function(res) {
                $scope.couponApplied = true;
                $scope.couponDiscount = res.data.discount_amount;
                $scope.showAlert('Coupon applied successfully!', 'success');
                $scope.fetchCart(); // reload totals
            })
            .catch(function(err) {
                $scope.showAlert(err.data.message || 'Invalid coupon code.', 'danger');
            })
            .finally(function() {
                $scope.$parent.isLoading = false;
            });
    };

    // Load on init
    $scope.fetchCart();
}]);

/**
 * Checkout Controller
 */
app.controller('CheckoutController', ['$scope', '$http', '$window', function($scope, $http, $window) {
    $scope.paymentMethod = 'cod';
    $scope.selectedAddressId = '';
    $scope.notes = '';
    $scope.cart = {};

    // Address Addition Form
    $scope.newAddress = { full_name: '', phone: '', address_line1: '', address_line2: '', city: '', state: '', pincode: '', country: 'India', type: 'home', is_default: false };

    $scope.fetchCart = function() {
        $http.get('/api/cart').then(function(res) {
            $scope.cart = res.data;
        });
    };

    $scope.addNewAddress = function() {
        $scope.$parent.isLoading = true;
        $http.post('/api/addresses', $scope.newAddress)
            .then(function(res) {
                $scope.showAlert('Address added successfully.', 'success');
                // reload page or update addresses list
                $window.location.reload();
            })
            .catch(function(err) {
                $scope.showAlert('Failed to add address.', 'danger');
            })
            .finally(function() {
                $scope.$parent.isLoading = false;
            });
    };

    $scope.placeOrder = function() {
        if (!$scope.selectedAddressId) {
            $scope.showAlert('Please select a shipping address.', 'danger');
            return;
        }

        $scope.$parent.isLoading = true;

        const orderPayload = {
            address_id: $scope.selectedAddressId,
            payment_method: $scope.paymentMethod,
            notes: $scope.notes
        };

        $http.post('/api/orders', orderPayload)
            .then(function(res) {
                const order = res.data.order;
                
                if ($scope.paymentMethod === 'cod') {
                    // Success redirection
                    localStorage.removeItem('velora_cart');
                    $scope.$parent.updateCartCount();
                    $window.location.href = `/order-success/${order.order_number}`;
                } else if ($scope.paymentMethod === 'razorpay') {
                    // Initialize Razorpay SDK Payment
                    $scope.initiateRazorpayPayment(res.data);
                }
            })
            .catch(function(err) {
                $scope.showAlert(err.data.message || 'Failed to place order.', 'danger');
            })
            .finally(function() {
                $scope.$parent.isLoading = false;
            });
    };

    $scope.initiateRazorpayPayment = function(orderData) {
        const options = {
            key: orderData.razorpay_key,
            amount: orderData.razorpay_order.amount,
            currency: 'INR',
            name: 'Velora Fashion',
            description: 'Order Payment',
            order_id: orderData.razorpay_order.id,
            handler: function(response) {
                // Verify payment
                $http.post(`/api/orders/${orderData.order.order_number}/verify-payment`, {
                    razorpay_payment_id: response.razorpay_payment_id,
                    razorpay_order_id: response.razorpay_order_id,
                    razorpay_signature: response.razorpay_signature
                })
                .then(function() {
                    localStorage.removeItem('velora_cart');
                    $scope.$parent.updateCartCount();
                    $window.location.href = `/order-success/${orderData.order.order_number}`;
                })
                .catch(function() {
                    $scope.showAlert('Payment verification failed. Please contact support.', 'danger');
                });
            },
            prefill: {
                name: orderData.user.name,
                email: orderData.user.email,
                contact: orderData.user.phone
            },
            theme: {
                color: '#c5a880'
            }
        };

        const rzp = new Razorpay(options);
        rzp.open();
    };

    $scope.fetchCart();
}]);

/**
 * Customer Account Controller
 */
app.controller('AccountController', ['$scope', '$http', '$window', function($scope, $http, $window) {
    $scope.profile = {};
    
    // Address Edit
    $scope.editAddressData = {};

    $scope.updateProfile = function() {
        $scope.$parent.isLoading = true;
        $http.put('/api/customer/profile', $scope.profile)
            .then(function(res) {
                $scope.showAlert('Profile updated successfully.', 'success');
            })
            .catch(function(err) {
                $scope.showAlert('Failed to update profile.', 'danger');
            })
            .finally(function() {
                $scope.$parent.isLoading = false;
            });
    };

    $scope.deleteAddress = function(id) {
        if (!confirm('Are you sure you want to delete this address?')) return;
        $scope.$parent.isLoading = true;
        $http.delete(`/api/addresses/${id}`)
            .then(function() {
                $scope.showAlert('Address deleted.', 'success');
                $window.location.reload();
            })
            .catch(function() {
                $scope.showAlert('Failed to delete address.', 'danger');
            })
            .finally(function() {
                $scope.$parent.isLoading = false;
            });
    };

    $scope.makeDefaultAddress = function(id) {
        $scope.$parent.isLoading = true;
        $http.post(`/api/addresses/${id}/default`)
            .then(function() {
                $scope.showAlert('Default address updated.', 'success');
                $window.location.reload();
            })
            .catch(function() {
                $scope.showAlert('Failed to set default address.', 'danger');
            })
            .finally(function() {
                $scope.$parent.isLoading = false;
            });
    };

    // Return request logic
    $scope.returnRequest = { order_id: '', order_item_id: '', type: 'return', reason: '' };
    
    $scope.submitReturn = function() {
        $scope.$parent.isLoading = true;
        $http.post('/api/returns', $scope.returnRequest)
            .then(function() {
                $scope.showAlert('Return request submitted successfully.', 'success');
                $window.location.reload();
            })
            .catch(function(err) {
                $scope.showAlert(err.data.message || 'Failed to submit return request.', 'danger');
            })
            .finally(function() {
                $scope.$parent.isLoading = false;
            });
    };
}]);

/**
 * Authentication Controller
 */
app.controller('AuthController', ['$scope', '$http', '$window', '$interval', function($scope, $http, $window, $interval) {
    $scope.loginType = 'password'; // password or otp
    $scope.phoneForOtp = '';
    $scope.otpCode = '';
    $scope.otpSent = false;
    $scope.countdown = 0;
    
    $scope.credentials = { email: '', password: '' };
    $scope.regData = { name: '', phone: '', email: '', password: '', otp: '' };

    let countdownInterval = null;
    $scope.startOtpCountdown = function() {
        $scope.countdown = 60;
        if (countdownInterval) {
            $interval.cancel(countdownInterval);
        }
        countdownInterval = $interval(function() {
            if ($scope.countdown > 0) {
                $scope.countdown--;
            } else {
                $interval.cancel(countdownInterval);
            }
        }, 1000);
    };

    $scope.$on('$destroy', function() {
        if (countdownInterval) {
            $interval.cancel(countdownInterval);
        }
    });

    $scope.submitLogin = function() {
        $scope.$parent.isLoading = true;
        $http.post('/api/auth/login', $scope.credentials)
            .then(function(res) {
                $scope.showAlert('Login successful.', 'success');
                $window.location.href = '/account';
            })
            .catch(function(err) {
                $scope.showAlert(err.data.message || 'Invalid login details.', 'danger');
            })
            .finally(function() {
                $scope.$parent.isLoading = false;
            });
    };

    $scope.sendLoginOtp = function() {
        if (!$scope.phoneForOtp || $scope.phoneForOtp.length !== 10) {
            $scope.showAlert('Please enter a valid 10-digit mobile number.', 'danger');
            return;
        }

        $scope.$parent.isLoading = true;
        $http.post('/api/auth/otp/send', { phone: $scope.phoneForOtp, action: 'login' })
            .then(function() {
                $scope.otpSent = true;
                $scope.startOtpCountdown();
                $scope.showAlert('OTP sent to your phone number.', 'success');
            })
            .catch(function(err) {
                $scope.showAlert(err.data.message || 'Failed to send OTP.', 'danger');
            })
            .finally(function() {
                $scope.$parent.isLoading = false;
            });
    };

    $scope.verifyLoginOtp = function() {
        $scope.$parent.isLoading = true;
        $http.post('/api/auth/otp/verify', { phone: $scope.phoneForOtp, otp: $scope.otpCode, action: 'login' })
            .then(function() {
                $scope.showAlert('Login successful.', 'success');
                $window.location.href = '/account';
            })
            .catch(function(err) {
                $scope.showAlert(err.data.message || 'Invalid OTP.', 'danger');
            })
            .finally(function() {
                $scope.$parent.isLoading = false;
            });
    };

    $scope.sendRegisterOtp = function() {
        if (!$scope.regData.phone || $scope.regData.phone.length !== 10) {
            $scope.showAlert('Please enter a valid 10-digit phone number.', 'danger');
            return;
        }
        $scope.$parent.isLoading = true;
        $http.post('/api/auth/otp/send', { phone: $scope.regData.phone, action: 'register' })
            .then(function() {
                $scope.otpSent = true;
                $scope.startOtpCountdown();
                $scope.showAlert('OTP sent successfully.', 'success');
            })
            .catch(function(err) {
                $scope.showAlert(err.data.message || 'Failed to send OTP.', 'danger');
            })
            .finally(function() {
                $scope.$parent.isLoading = false;
            });
    };

    $scope.submitRegister = function() {
        $scope.$parent.isLoading = true;
        $http.post('/api/auth/register', $scope.regData)
            .then(function() {
                $scope.showAlert('Registration successful.', 'success');
                $window.location.href = '/account';
            })
            .catch(function(err) {
                $scope.showAlert(err.data.message || 'Registration failed.', 'danger');
            })
            .finally(function() {
                $scope.$parent.isLoading = false;
            });
    };
}]);

/**
 * Admin Shared Master Controller
 */
app.controller('AdminMainController', ['$scope', '$http', '$window', function($scope, $http, $window) {
    $scope.isLoading = false;
    $scope.toastMessage = '';
    $scope.toastType = 'success';
    const toastEl = document.getElementById('veloraToast');
    let bootstrapToast = null;

    $scope.showAlert = function(message, type = 'success') {
        $scope.toastMessage = message;
        $scope.toastType = type;
        if (!bootstrapToast && toastEl) {
            bootstrapToast = new bootstrap.Toast(toastEl);
        }
        if (bootstrapToast) {
            toastEl.className = 'toast align-items-center text-white border-0 bg-' + (type === 'error' || type === 'danger' ? 'danger' : (type === 'success' ? 'success' : 'info'));
            bootstrapToast.show();
        }
    };

    $scope.adminLogout = function() {
        $scope.isLoading = true;
        $http.post('/api/admin/logout')
            .then(function() {
                $scope.showAlert('Logged out successfully.', 'success');
                $window.location.href = '/admin/login';
            })
            .catch(function() {
                $scope.showAlert('Logout failed.', 'danger');
            })
            .finally(function() {
                $scope.isLoading = false;
            });
    };
}]);

/**
 * Admin Auth Controller (Login)
 */
app.controller('AdminAuthController', ['$scope', '$http', '$window', function($scope, $http, $window) {
    $scope.credentials = { email: '', password: '' };

    $scope.submitLogin = function() {
        $scope.$parent.isLoading = true;
        $http.post('/api/admin/login', $scope.credentials)
            .then(function() {
                $window.location.href = '/admin/dashboard';
            })
            .catch(function(err) {
                $scope.showAlert(err.data.message || 'Invalid admin credentials.', 'danger');
            })
            .finally(function() {
                $scope.$parent.isLoading = false;
            });
    };
}]);

/**
 * Admin Category Management Controller
 */
app.controller('AdminCategoryController', ['$scope', '$http', function($scope, $http) {
    $scope.categories = [];
    $scope.editingCategory = null;
    $scope.newCategory = { name: '', slug: '', parent_id: null, is_active: true };

    $scope.fetchCategories = function() {
        $scope.$parent.isLoading = true;
        $http.get('/api/admin/categories')
            .then(function(res) {
                $scope.categories = res.data;
            })
            .finally(function() {
                $scope.$parent.isLoading = false;
            });
    };

    $scope.saveCategory = function() {
        $scope.$parent.isLoading = true;
        if ($scope.editingCategory) {
            $http.put(`/api/admin/categories/${$scope.editingCategory.id}`, $scope.editingCategory)
                .then(function() {
                    $scope.showAlert('Category updated successfully.', 'success');
                    $scope.editingCategory = null;
                    $scope.fetchCategories();
                })
                .finally(function() {
                    $scope.$parent.isLoading = false;
                });
        } else {
            $http.post('/api/admin/categories', $scope.newCategory)
                .then(function() {
                    $scope.showAlert('Category created successfully.', 'success');
                    $scope.newCategory = { name: '', slug: '', parent_id: null, is_active: true };
                    $scope.fetchCategories();
                })
                .finally(function() {
                    $scope.$parent.isLoading = false;
                });
        }
    };

    $scope.editCategory = function(cat) {
        $scope.editingCategory = angular.copy(cat);
    };

    $scope.deleteCategory = function(cat) {
        if (!confirm('Are you sure you want to delete this category?')) return;
        $scope.$parent.isLoading = true;
        $http.delete(`/api/admin/categories/${cat.id}`)
            .then(function() {
                $scope.showAlert('Category deleted.', 'success');
                $scope.fetchCategories();
            })
            .finally(function() {
                $scope.$parent.isLoading = false;
            });
    };

    $scope.fetchCategories();
}]);

/**
 * Admin Product Management Controller
 */
app.controller('AdminProductController', ['$scope', '$http', function($scope, $http) {
    $scope.products = [];
    $scope.pagination = {};
    $scope.categories = [];
    $scope.searchQuery = '';
    
    // Product creation form
    $scope.product = { name: '', slug: '', sku: '', category_id: '', mrp: 0, selling_price: 0, stock: 0, is_active: true };

    $scope.fetchProducts = function(page = 1) {
        $scope.$parent.isLoading = true;
        $http.get('/api/admin/products', { params: { page: page, search: $scope.searchQuery } })
            .then(function(res) {
                $scope.products = res.data.data;
                $scope.pagination = res.data;
            })
            .finally(function() {
                $scope.$parent.isLoading = false;
            });
    };

    $scope.fetchCategories = function() {
        $http.get('/api/admin/categories').then(function(res) {
            $scope.categories = res.data;
        });
    };

    $scope.saveProduct = function() {
        $scope.$parent.isLoading = true;
        $http.post('/api/admin/products', $scope.product)
            .then(function() {
                $scope.showAlert('Product saved successfully.', 'success');
                $scope.product = { name: '', slug: '', sku: '', category_id: '', mrp: 0, selling_price: 0, stock: 0, is_active: true };
                $scope.fetchProducts();
            })
            .catch(function(err) {
                $scope.showAlert('Failed to save product.', 'danger');
            })
            .finally(function() {
                $scope.$parent.isLoading = false;
            });
    };

    $scope.deleteProduct = function(id) {
        if (!confirm('Are you sure you want to delete this product?')) return;
        $scope.$parent.isLoading = true;
        $http.delete(`/api/admin/products/${id}`)
            .then(function() {
                $scope.showAlert('Product deleted.', 'success');
                $scope.fetchProducts();
            })
            .finally(function() {
                $scope.$parent.isLoading = false;
            });
    };

    // Load initial
    $scope.fetchProducts();
    $scope.fetchCategories();
}]);

/**
 * Admin Order Management Controller
 */
app.controller('AdminOrderController', ['$scope', '$http', '$window', function($scope, $http, $window) {
    $scope.orders = [];
    $scope.pagination = {};
    
    $scope.fetchOrders = function(page = 1) {
        $scope.$parent.isLoading = true;
        $http.get('/api/admin/orders', { params: { page: page } })
            .then(function(res) {
                $scope.orders = res.data.data;
                $scope.pagination = res.data;
            })
            .finally(function() {
                $scope.$parent.isLoading = false;
            });
    };

    $scope.updateStatus = function(orderId, status) {
        $scope.$parent.isLoading = true;
        $http.patch(`/api/admin/orders/${orderId}/status`, { status: status })
            .then(function() {
                $scope.showAlert('Order status updated.', 'success');
                $window.location.reload();
            })
            .catch(function() {
                $scope.showAlert('Failed to update status.', 'danger');
            })
            .finally(function() {
                $scope.$parent.isLoading = false;
            });
    };

    $scope.syncShiprocket = function(orderId) {
        $scope.$parent.isLoading = true;
        $http.post(`/api/admin/orders/${orderId}/shiprocket`)
            .then(function(res) {
                $scope.showAlert('Shiprocket sync successful: AWB generated.', 'success');
                $window.location.reload();
            })
            .catch(function(err) {
                $scope.showAlert(err.data.message || 'Shiprocket sync failed.', 'danger');
            })
            .finally(function() {
                $scope.$parent.isLoading = false;
            });
    };

    if (document.getElementById('ordersListContainer')) {
        $scope.fetchOrders();
    }
}]);

/**
 * Admin Customer Management Controller
 */
app.controller('AdminCustomerController', ['$scope', '$http', function($scope, $http) {
    $scope.customers = [];
    $scope.pagination = {};
    $scope.search = '';

    $scope.fetchCustomers = function(page = 1) {
        $scope.$parent.isLoading = true;
        $http.get('/api/admin/customers', { params: { page: page, search: $scope.search } })
            .then(function(res) {
                $scope.customers = res.data.data;
                $scope.pagination = res.data;
            })
            .finally(function() {
                $scope.$parent.isLoading = false;
            });
    };

    $scope.fetchCustomers();
}]);

/**
 * Admin Coupon Management Controller
 */
app.controller('AdminCouponController', ['$scope', '$http', function($scope, $http) {
    $scope.coupons = [];
    $scope.newCoupon = { code: '', discount_type: 'percentage', discount_amount: 0, min_purchase: 0, max_discount: 0, expires_at: '', is_active: true };

    $scope.fetchCoupons = function() {
        $scope.$parent.isLoading = true;
        $http.get('/api/admin/coupons')
            .then(function(res) {
                $scope.coupons = res.data.data || res.data;
            })
            .finally(function() {
                $scope.$parent.isLoading = false;
            });
    };

    $scope.saveCoupon = function() {
        $scope.$parent.isLoading = true;
        $http.post('/api/admin/coupons', $scope.newCoupon)
            .then(function() {
                $scope.showAlert('Coupon saved successfully.', 'success');
                $scope.newCoupon = { code: '', discount_type: 'percentage', discount_amount: 0, min_purchase: 0, max_discount: 0, expires_at: '', is_active: true };
                $scope.fetchCoupons();
            })
            .finally(function() {
                $scope.$parent.isLoading = false;
            });
    };

    $scope.deleteCoupon = function(id) {
        if (!confirm('Delete this coupon?')) return;
        $scope.$parent.isLoading = true;
        $http.delete(`/api/admin/coupons/${id}`)
            .then(function() {
                $scope.showAlert('Coupon deleted.', 'success');
                $scope.fetchCoupons();
            })
            .finally(function() {
                $scope.$parent.isLoading = false;
            });
    };

    $scope.fetchCoupons();
}]);

/**
 * Admin Review Controller
 */
app.controller('AdminReviewController', ['$scope', '$http', function($scope, $http) {
    $scope.reviews = [];
    $scope.replyText = {};

    $scope.fetchReviews = function() {
        $scope.$parent.isLoading = true;
        $http.get('/api/admin/reviews')
            .then(function(res) {
                $scope.reviews = res.data.data || res.data;
            })
            .finally(function() {
                $scope.$parent.isLoading = false;
            });
    };

    $scope.approveReview = function(id) {
        $scope.$parent.isLoading = true;
        $http.patch(`/api/admin/reviews/${id}/approve`)
            .then(function() {
                $scope.showAlert('Review approved.', 'success');
                $scope.fetchReviews();
            })
            .finally(function() {
                $scope.$parent.isLoading = false;
            });
    };

    $scope.submitReply = function(id) {
        if (!$scope.replyText[id]) return;
        $scope.$parent.isLoading = true;
        $http.post(`/api/admin/reviews/${id}/reply`, { reply: $scope.replyText[id] })
            .then(function() {
                $scope.showAlert('Reply posted.', 'success');
                $scope.replyText[id] = '';
                $scope.fetchReviews();
            })
            .finally(function() {
                $scope.$parent.isLoading = false;
            });
    };

    $scope.fetchReviews();
}]);

/**
 * Admin Returns Controller
 */
app.controller('AdminReturnController', ['$scope', '$http', function($scope, $http) {
    $scope.returns = [];

    $scope.fetchReturns = function() {
        $scope.$parent.isLoading = true;
        $http.get('/api/admin/returns')
            .then(function(res) {
                $scope.returns = res.data.data || res.data;
            })
            .finally(function() {
                $scope.$parent.isLoading = false;
            });
    };

    $scope.updateStatus = function(id, status) {
        $scope.$parent.isLoading = true;
        $http.patch(`/api/admin/returns/${id}/status`, { status: status })
            .then(function() {
                $scope.showAlert('Return request status updated.', 'success');
                $scope.fetchReturns();
            })
            .finally(function() {
                $scope.$parent.isLoading = false;
            });
    };

    $scope.fetchReturns();
}]);

/**
 * Admin Settings Controller
 */
app.controller('AdminSettingController', ['$scope', '$http', function($scope, $http) {
    $scope.settings = {};

    $scope.updateSettings = function() {
        $scope.$parent.isLoading = true;
        $http.post('/api/admin/settings', $scope.settings)
            .then(function() {
                $scope.showAlert('Settings saved successfully.', 'success');
            })
            .finally(function() {
                $scope.$parent.isLoading = false;
            });
    };
}]);

/**
 * Admin Reports & Analytics Controller
 */
app.controller('AdminReportController', ['$scope', '$http', function($scope, $http) {
    $scope.salesReport = [];
    $scope.inventoryReport = [];
    $scope.revenueReport = [];

    $scope.loadSalesData = function() {
        $http.get('/api/admin/reports/sales').then(function(res) { $scope.salesReport = res.data; });
    };

    $scope.loadInventoryData = function() {
        $http.get('/api/admin/reports/inventory').then(function(res) { $scope.inventoryReport = res.data; });
    };

    $scope.loadRevenueData = function() {
        $http.get('/api/admin/reports/revenue').then(function(res) { $scope.revenueReport = res.data; });
    };

    $scope.loadSalesData();
    $scope.loadInventoryData();
    $scope.loadRevenueData();
}]);
