CREATE INDEX idx_orders_user_id ON orders (user_id);
CREATE INDEX idx_orders_created_at ON orders (created_at);
CREATE INDEX idx_orders_user_created ON orders (user_id, created_at);
CREATE INDEX idx_order_items_user_created ON order_items (order_id);
CREATE INDEX idx_payments_user_created ON payments (order_id);
