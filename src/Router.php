<?php
namespace App;

class Router {
    private $routes = [];

    public function addRoute($pattern, $callback) {
        // addRoute() nhận vào một biểu thức chính quy đại diện cho URI
        // và hàm xử lý (controller + action). Hàm lưu cặp pattern-callback
        // vào mảng $routes để về sau match() có thể dò tìm và thực thi.
        $this->routes[$pattern] = $callback;
    }
    
    public function match($uri) {
        // match() chịu trách nhiệm chọn handler phù hợp với $uri hiện tại.
        // Để tránh pattern ngắn "ăn" nhầm request dài hơn, nó sắp xếp
        // $routes theo độ dài giảm dần rồi lần lượt thử preg_match().
        // Khi URI trùng khớp pattern, match() lấy các tham số động (nếu có)
        // và gọi callback tương ứng, sau đó dừng lại.
        // Sort routes by specificity (longer patterns first)
        uksort($this->routes, function ($a, $b) {
            return strlen($b) - strlen($a);
        });

        foreach ($this->routes as $pattern => $callback) {
            if (preg_match($pattern, $uri, $matches)) {
                array_shift($matches); // Remove the full match
                call_user_func_array($callback, $matches);
                return;
            }
        }
        
        // No route matched - show 404
        http_response_code(404);
        echo '<h1>404 - Page Not Found</h1>';
        echo '<p>The requested URL ' . htmlspecialchars($uri) . ' was not found on this server.</p>';
    }
}
