import apiClient from "./api";
import { API_ENDPOINTS } from "@/constants/apiEndpoints";
import type { Product, ApiResponse } from "@/types";

export const productService = {
  getProducts(
    params: { page?: number; search?: string; sort_by?: string; sort_order?: string } = {},
  ) {
    return apiClient.get<ApiResponse<Product[]>>(API_ENDPOINTS.PRODUCTS, { params });
  },

  uploadProducts(formData: FormData) {
    return apiClient.post(API_ENDPOINTS.UPLOAD_PRODUCTS, formData, {
      headers: {
        "Content-Type": "multipart/form-data",
      },
    });
  },
};
