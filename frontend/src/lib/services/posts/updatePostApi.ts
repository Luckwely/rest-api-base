import axios from "axios";
import type { postSchemType } from "../../../schema/post.schema";

export async function updatePostApi(id: number, data: postSchemType) {
    const response = await axios.put(
        `http://127.0.0.1:8000/api/posts/${id}`,
        data,
        {
            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json"
            }
        }
    );

    return response.data;
}
