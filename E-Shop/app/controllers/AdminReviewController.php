<?php

class AdminReviewController extends Controller {
    
    public function index() {
        $this->requireAdmin();
        
        $db = Database::getInstance();
        $sql = "SELECT r.*, p.name as product_name, u.name as user_name 
                FROM reviews r 
                LEFT JOIN products p ON r.product_id = p.id 
                LEFT JOIN users u ON r.user_id = u.id 
                ORDER BY r.created_at DESC";
        $reviews = $db->select($sql);
        
        $this->view('admin/reviews/index', [
            'title' => 'Manage Reviews',
            'reviews' => $reviews
        ]);
    }
    
    public function updateStatus($id) {
        $this->requireAdmin();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validate_csrf();
            
            $status = sanitize($_POST['status'] ?? '');
            
            if (in_array($status, ['pending', 'approved', 'rejected'])) {
                Review::updateStatus($id, $status);
                Session::flash('success', 'Review status updated.');
            }
        }
        
        $this->redirect('/admin/reviews');
    }
    
    public function delete($id) {
        $this->requireAdmin();
        
        Review::delete($id);
        Session::flash('success', 'Review deleted.');
        $this->redirect('/admin/reviews');
    }
}
