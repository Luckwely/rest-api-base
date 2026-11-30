import axios from "axios";
import type { postSchemType } from "../../../schema/post.schema";

export async function createPostApi(data: postSchemType) {
    const response = await axios.post(
        "http://127.0.0.1:8000/api/posts",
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
