import { ref, onMounted } from "vue";
import { productService } from "@/services/productService";
import type { Product, Pagination } from "@/types";

export function useProducts() {
  const products = ref<Product[]>([]);
  const pagination = ref<Pagination | null>(null);
  const loading = ref(false);
  const searchQuery = ref("");
  const sortBy = ref("id");
  const sortOrder = ref<"asc" | "desc">("asc");

  const fetchProducts = async (page = 1) => {
    loading.value = true;
    try {
      const response = await productService.getProducts({
        page,
        search: searchQuery.value || undefined,
        sort_by: sortBy.value,
        sort_order: sortOrder.value,
      });
      products.value = response.data.data;
      pagination.value = response.data.pagination || null;
    } catch (error) {
      console.error("Failed to fetch products", error);
    } finally {
      loading.value = false;
    }
  };

  const toggleSort = (column: string) => {
    if (sortBy.value === column) {
      sortOrder.value = sortOrder.value === "asc" ? "desc" : "asc";
    } else {
      sortBy.value = column;
      sortOrder.value = "asc";
    }
    fetchProducts(1);
  };

  const handleSearch = () => {
    fetchProducts(1);
  };

  onMounted(() => {
    fetchProducts();
  });

  return {
    products,
    pagination,
    loading,
    searchQuery,
    sortBy,
    sortOrder,
    fetchProducts,
    handleSearch,
    toggleSort,
  };
}
