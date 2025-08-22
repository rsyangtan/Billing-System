TYPE=TRIGGERS
triggers='CREATE DEFINER=`root`@`localhost` TRIGGER `amounts` BEFORE INSERT ON `cart` FOR EACH ROW BEGIN\nUPDATE p_name,product\nSET p_name.quantity=p_name.quantity-NEW.QUANTITY\nWHERE NEW.MODEL_ID=product.model_id AND\nproduct.name_id=p_name.name_id;\nEND'
sql_modes=524288
definers='root@localhost'
client_cs_names='utf8mb4'
connection_cl_names='utf8mb4_general_ci'
db_cl_names='utf8mb4_general_ci'
created=1716114978102428
