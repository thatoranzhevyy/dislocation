.PHONY: serve dev start

serve:
	php artisan serve

dev:
	npm run dev

start:
	# Запускает одновременно npm dev и Laravel сервер
	# Для Linux/macOS
	@echo "Запускаю npm run dev и php artisan serve одновременно..."
	@npm run dev & php artisan serve
